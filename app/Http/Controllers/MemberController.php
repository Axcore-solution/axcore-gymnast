<?php

namespace App\Http\Controllers;

use App\Mail\WaiverCopy;
use App\Models\Member;
use App\Models\Package;
use Axcore\CoreSaas\Models\LedgerAccount;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $query = Member::with('package')->latest();

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('members.index', ['members' => $query->paginate(20)->withQueryString()]);
    }

    public function create(): View
    {
        $packages = Package::where('active', true)->orderBy('name')->get();

        return view('members.create', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'package_id' => ['required', 'exists:packages,id'],
            'joined_on' => ['required', 'date'],
            'signature_data_url' => ['nullable', 'string'],
        ]);

        $package = Package::findOrFail($data['package_id']);
        $joinedOn = \Illuminate\Support\Carbon::parse($data['joined_on']);

        $isFixedTerm = $package->duration_months > 1;
        $packageEndsOn = $isFixedTerm ? $joinedOn->copy()->addMonths($package->duration_months) : null;
        $nextDueOn = $isFixedTerm ? $packageEndsOn : $joinedOn->copy()->addMonth();

        $member = Member::create([
            'package_id' => $package->id,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'joined_on' => $joinedOn,
            'package_starts_on' => $joinedOn,
            'package_ends_on' => $packageEndsOn,
            'next_due_on' => $nextDueOn,
            'status' => 'active',
        ]);

        // Signature (optional: member may prefer to print & sign on paper instead)
        if (! empty($data['signature_data_url']) && str_starts_with($data['signature_data_url'], 'data:image/png;base64,')) {
            $png = base64_decode(substr($data['signature_data_url'], strlen('data:image/png;base64,')));
            $path = "signatures/{$member->organization_id}/member-{$member->id}.png";
            Storage::disk('public')->put($path, $png);
            $member->update([
                'waiver_signed_at' => now(),
                'waiver_signature_path' => Storage::disk('public')->url($path),
            ]);
        }

        // Record the enrollment payment in the ledger and email a copy of the waiver.
        $this->recordPayment($member, $package->price_cents, 'Enrollment: '.$package->name);

        if ($member->email) {
            Mail::to($member->email)->send(new WaiverCopy($member));
        }

        return redirect()->route('members.show', $member)->with('status', 'Member enrolled.');
    }

    public function show(Member $member): View
    {
        return view('members.show', compact('member'));
    }

    public function recordPaymentAction(Member $member): RedirectResponse
    {
        if (! $member->package) {
            return back()->withErrors(['package' => 'This member has no package to bill.']);
        }

        $this->recordPayment($member, $member->package->price_cents, 'Renewal: '.$member->package->name);

        if ($member->package->duration_months > 1) {
            $member->package_ends_on = now()->addMonths($member->package->duration_months);
            $member->next_due_on = $member->package_ends_on;
        } else {
            $member->next_due_on = now()->addMonth();
        }
        $member->save();

        return back()->with('status', 'Payment recorded and due date updated.');
    }

    public function cancel(Member $member): RedirectResponse
    {
        $member->update(['status' => 'cancelled']);

        return back()->with('status', 'Member marked as cancelled.');
    }

    protected function recordPayment(Member $member, int $amountCents, string $description): Transaction
    {
        $orgId = Tenant::id();

        $account = LedgerAccount::firstOrCreate(
            ['organization_id' => $orgId, 'type' => 'income', 'name' => 'Membership Income'],
        );

        return Transaction::create([
            'organization_id' => $orgId,
            'ledger_account_id' => $account->id,
            'direction' => 'credit',
            'amount_cents' => $amountCents,
            'currency' => 'USD',
            'description' => $description,
            'reference_type' => Member::class,
            'reference_id' => $member->id,
            'occurred_on' => now()->toDateString(),
        ]);
    }
}
