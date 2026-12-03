<?php

namespace App\Http\Controllers\Auth;

use App\Actions\ProvisionGymOrganization;
use App\Http\Controllers\Controller;
use App\Mail\NewTrialStarted;
use App\Mail\TrialMail;
use App\Models\User;
use Axcore\CoreSaas\Support\Currencies;
use Axcore\CoreSaas\Support\Locales;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Self-serve signup: a gym creates its own account and starts a 14-day, no-limits free trial. */
class SignupController extends Controller
{
    /** Throwaway-mailbox domains that are refused (no real owner behind them). */
    private const DISPOSABLE = [
        'mailinator.com', 'guerrillamail.com', '10minutemail.com', 'tempmail.com', 'yopmail.com',
        'trashmail.com', 'getnada.com', 'sharklasers.com',
    ];

    /** Seconds a human needs at minimum to fill the form. */
    private const MIN_SECONDS = 2;

    public function show(): View
    {
        return view('auth.signup', ['ts' => Crypt::encryptString((string) now()->timestamp)]);
    }

    public function store(Request $request, ProvisionGymOrganization $provision): RedirectResponse
    {
        // Bot traps: a hidden field only bots fill, and a form handed in faster than a human can type.
        $this->guardAgainstBots($request);

        $request->merge([
            'gym_name' => $this->clean($request->input('gym_name')),
            'name' => $this->clean($request->input('name')),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
            'phone' => $this->clean($request->input('phone')),
        ]);

        $data = $request->validate([
            'gym_name' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'password' => ['required', 'string', 'min:8', 'max:128'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{5,40}$/'],
            'terms' => ['accepted'],
        ], [
            'gym_name.required' => __('Please enter your gym name.'),
            'name.required' => __('Please enter your name.'),
            'email.required' => __('Please enter a valid email address.'),
            'email.email' => __('Please enter a valid email address.'),
            'password.required' => __('Please choose a password.'),
            'password.min' => __('Your password must be at least 8 characters.'),
            'phone.regex' => __('Please enter a valid phone number.'),
            'terms.accepted' => __('Please agree to the Terms and Privacy Policy to continue.'),
            'gym_name.max' => __('That is too long (at most :max characters).'),
            'name.max' => __('That is too long (at most :max characters).'),
            'email.max' => __('That is too long (at most :max characters).'),
            'password.max' => __('That is too long (at most :max characters).'),
            'phone.max' => __('That is too long (at most :max characters).'),
        ]);

        $domain = substr(strrchr($data['email'], '@') ?: '', 1);
        if (in_array($domain, self::DISPOSABLE, true)) {
            throw ValidationException::withMessages(['email' => __('Please use a permanent email address, not a disposable one.')]);
        }

        $emailTaken = fn () => ValidationException::withMessages(['email' => __('An account with this email already exists. Log in or reset your password.')]);
        if (User::where('email', $data['email'])->exists()) {
            throw $emailTaken();
        }

        $country = $request->attributes->get('country');
        $currency = (string) $request->attributes->get('display_currency');

        try {
            $result = $provision->handle($data['gym_name'], $data['name'], $data['email'], $data['password'], [
                'trial_days' => 14,
                'currency' => Currencies::valid($currency) ? $currency : 'USD',
                'locale' => Locales::current(),
                'phone' => $data['phone'] ?? null,
                'country' => is_string($country) ? $country : null,
                'timezone' => $this->timezone($request->input('timezone'), $country),
                'source' => 'signup',
            ]);
        } catch (UniqueConstraintViolationException) {
            throw $emailTaken();
        }

        ['organization' => $organization, 'user' => $user, 'subscription' => $subscription] = $result;

        // Mail problems must never break a signup.
        try {
            Mail::to($user->email)->send(TrialMail::welcome($organization, $subscription, $user->name));
        } catch (\Throwable $e) {
            report($e);
        }
        if ($domain !== 'axcore-e2e.test') {
            try {
                Mail::to(config('mail.demo_requests_to', 'perfect.fahad@gmail.com'))
                    ->send(new NewTrialStarted($organization, $user->name, $user->email, is_string($country) ? $country : null));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', __('Welcome to Gymnast! Your 14-day free trial has started.'));
    }

    private function guardAgainstBots(Request $request): void
    {
        $fail = fn () => throw ValidationException::withMessages(['form' => __('Please wait a moment and try again.')]);

        if (filled($request->input('company_url'))) {
            $fail();
        }

        try {
            $sent = (int) Crypt::decryptString((string) $request->input('_ts'));
        } catch (DecryptException) {
            $fail();
        }

        if (now()->timestamp - $sent < self::MIN_SECONDS) {
            $fail();
        }
    }

    private function clean(mixed $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags((string) $value)) ?? '');
    }

    /** Browser timezone if valid, else the first zone of the visitor's country, else UTC. */
    private function timezone(mixed $submitted, mixed $country): string
    {
        if (is_string($submitted) && in_array($submitted, \DateTimeZone::listIdentifiers(), true)) {
            return $submitted;
        }

        if (is_string($country) && preg_match('/^[A-Z]{2}$/', $country)) {
            return \DateTimeZone::listIdentifiersByCountry($country)[0] ?? 'UTC';
        }

        return 'UTC';
    }
}
