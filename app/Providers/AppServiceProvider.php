<?php

namespace App\Providers;

use App\Models\Member;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        \Axcore\CoreSaas\Services\LicenseReporter::metricsUsing(function ($org) {
            $db = \Illuminate\Support\Facades\DB::class;
            $count = fn (string $t, $cb = null) => (int) ($cb ? $cb($db::table($t)->where('organization_id', $org->id)) : $db::table($t)->where('organization_id', $org->id))->count();

            return [
                'members' => $count('members'),
                'instructors' => $count('instructors'),
                'payments' => (int) $db::table('transactions')->where('organization_id', $org->id)->where('direction', 'credit')->count(),
                'revenue' => (int) round(((int) $db::table('transactions')->where('organization_id', $org->id)->where('direction', 'credit')->sum('amount_cents')) / 100),
            ];
        });

        $version = (string) @filemtime(public_path('assets/app.css')).@filemtime(public_path('assets/app.js'));
        View::share('assetVersion', substr(md5($version), 0, 8));

        View::composer('layouts.app', function ($view) {
            $org = Tenant::current();
            $view->with([
                'subscription' => $org?->activeSubscription,
                'overdueCount' => $org ? Member::where('status', 'active')->where('next_due_on', '<', today()->toDateString())->count() : 0,
            ]);
        });

        ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = url(route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()], false));

            return (new MailMessage)
                ->subject(__('Reset your Gymnast password'))
                ->greeting(__('Hi :name,', ['name' => $notifiable->name]))
                ->line(__('We received a request to reset the password for your Gymnast account.'))
                ->action(__('Choose a new password'), $url)
                ->line(__('This link expires in 60 minutes. If you did not ask for a reset, you can ignore this email.'))
                ->salutation(__('The Gymnast team, Axcore Solutions'));
        });
    }
}
