<?php

namespace App\Http\Controllers;

use App\Mail\WaiverCopy;
use App\Models\Member;
use App\Models\Package;
use Axcore\CoreSaas\Models\LedgerAccount;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Pdf\CardBuilder;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberController extends Controller
{
    public const TABS = ['all' => 'All', 'active' => 'Active', 'overdue' => 'Overdue', 'expiring' => 'Expiring', 'cancelled' => 'Cancelled'];

    public function index(Request $request): View
    {
        $tab = array_key_exists((string) $request->query('tab'), self::TABS) ? (string) $request->query('tab') : 'all';
        $q = trim((string) $request->query('q'));

        $counts = [];
        foreach (array_keys(self::TABS) as $key) {
            $counts[$key] = self::filtered($key, '')->count();
        }

        return view('members.index', [
            'members' => self::filtered($tab, $q)->with('package')->latest()->paginate(25)->withQueryString(),
            'tab' => $tab,
            'q' => $q,
            'counts' => $counts,
        ]);
    }

    /** Shared by the list page and its exports so both always show the same members. */
    public static function filtered(string $tab, string $q): Builder
    {
        $today = today()->toDateString();
        $query = Member::query();

        match ($tab) {
            'active' => $query->where('status', 'active'),
            'overdue' => $query->where('status', 'active')->where('next_due_on', '<', $today),
            'expiring' => $query->where('status', 'active')->whereBetween('package_ends_on', [$today, today()->addDays(7)->toDateString()]),
            'cancelled' => $query->where('status', '!=', 'active'),
            default => null,
        };

        if ($q !== '') {
            $query->where(function (Builder $w) use ($q) {
                $w->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%')
                    ->orWhere('phone', 'like', '%'.$q.'%');
                if (preg_match('/(\d+)\s*$/', $q, $m)) {
                    $w->orWhere('member_no', (int) $m[1]);
                }
            });
        }

        return $query;
    }

    public function create(): View
    {
        return view('members.create', ['packages' => Package::where('active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'joined_on' => ['required', 'date', 'before_or_equal:'.today()->addYear()->toDateString()],
            'signature_data_url' => ['nullable', 'string', 'max:2000000'],
        ]);

        $package = Package::where('active', true)->findOrFail($data['package_id']);
        $joinedOn = Carbon::parse($data['joined_on']);
        $isFixedTerm = $package->duration_months > 1;
        $endsOn = $isFixedTerm ? $joinedOn->copy()->addMonthsNoOverflow($package->duration_months) : null;

        $member = DB::transaction(function () use ($data, $package, $joinedOn, $endsOn, $isFixedTerm) {
            $member = Member::create([
                'package_id' => $package->id,
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'joined_on' => $joinedOn,
                'package_starts_on' => $joinedOn,
                'package_ends_on' => $endsOn,
                'next_due_on' => $isFixedTerm ? $endsOn : $joinedOn->copy()->addMonthNoOverflow(),
                'status' => 'active',
            ]);

            $this->storeSignature($member, $data['signature_data_url'] ?? null);
            $this->recordPayment($member, $package->price_cents, 'Enrollment: '.$package->name);

            return $member;
        });

        if ($member->email) {
            try {
                Mail::to($member->email)->send(new WaiverCopy($member));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('members.show', $member)
            ->with('status', __(':name is enrolled', ['name' => $member->name]))
            ->with('status_detail', __('Waiver, membership card and invoice are ready below.'));
    }

    public function show(Member $member, CardBuilder $cards): View
    {
        $member->load('package');

        return view('members.show', [
            'member' => $member,
            'payments' => $member->payments()->orderByDesc('occurred_on')->orderByDesc('id')->get(),
            'cardView' => $cards->viewData($member->organization, MemberCardController::cardData($member)),
        ]);
    }

    public function recordPaymentAction(Member $member): RedirectResponse
    {
        if (! $member->package) {
            return back()->with('error', __('This member has no package to bill.'));
        }

        DB::transaction(function () use ($member) {
            $this->recordPayment($member, $member->package->price_cents, 'Renewal: '.$member->package->name);

            // Renew from the later of today or the current due date, so paying early never loses days.
            $from = $member->next_due_on && $member->next_due_on->gt(today()) ? $member->next_due_on->copy() : today();

            if ($member->package->duration_months > 1) {
                $member->package_starts_on = $from;
                $member->package_ends_on = $from->copy()->addMonthsNoOverflow($member->package->duration_months);
                $member->next_due_on = $member->package_ends_on;
            } else {
                $member->next_due_on = $from->copy()->addMonthNoOverflow();
            }
            $member->save();
        });

        return back()->with('status', __('Payment recorded'))->with('status_detail', __('Next due :date. The invoice is in the payment history.', ['date' => \App\Support\Fmt::date($member->next_due_on)]));
    }

    public function cancel(Member $member): RedirectResponse
    {
        $member->update(['status' => 'cancelled']);

        return back()->with('status', __('Membership cancelled'));
    }

    public function reactivate(Member $member): RedirectResponse
    {
        $member->update(['status' => 'active']);

        return back()->with('status', __('Membership reactivated'))->with('status_detail', __('Record a payment to move the next due date forward.'));
    }

    private function storeSignature(Member $member, ?string $dataUrl): void
    {
        if (! $dataUrl || ! str_starts_with($dataUrl, 'data:image/png;base64,')) {
            return;
        }

        $png = base64_decode(substr($dataUrl, strlen('data:image/png;base64,')), true);

        // Only accept a real PNG image (checked from its bytes, not the claimed type).
        if ($png === false || ! @imagecreatefromstring($png) || substr($png, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return;
        }

        $path = 'signatures/'.$member->organization_id.'/member-'.$member->id.'-'.Str::lower(Str::random(10)).'.png';
        Storage::disk('local')->put($path, $png);

        $member->forceFill(['waiver_signed_at' => now(), 'waiver_signature_path' => 'private/'.$path])->save();
    }

    private function recordPayment(Member $member, int $amountCents, string $description): Transaction
    {
        $orgId = Tenant::id();
        $account = LedgerAccount::firstOrCreate(['organization_id' => $orgId, 'type' => 'income', 'name' => 'Membership Income']);

        return Transaction::create([
            'organization_id' => $orgId,
            'ledger_account_id' => $account->id,
            'direction' => 'credit',
            'amount_cents' => $amountCents,
            'currency' => Tenant::current()?->currency ?: 'USD',
            'description' => $description,
            'reference_type' => Member::class,
            'reference_id' => $member->id,
            'occurred_on' => now()->toDateString(),
        ]);
    }
}
