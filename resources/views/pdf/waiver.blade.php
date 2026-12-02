<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: sans-serif; font-size: 12px; color: #1b1b18; line-height: 1.5; }
    h1 { font-size: 18px; margin-bottom: 2px; }
    .sub { color: #706f6c; margin-bottom: 20px; }
    .sign-block { margin-top: 40px; display: flex; justify-content: space-between; }
    .sign-line { border-top: 1px solid #1b1b18; width: 220px; padding-top: 4px; font-size: 10px; }
    .signature-img { height: 50px; display: block; margin-bottom: 4px; }
    .footer { margin-top: 40px; font-size: 9px; color: #a1a09a; text-align: center; }
</style>
</head>
<body>
    <h1>{{ $organization->name }} &ndash; Liability Waiver and Release</h1>
    <div class="sub">Member: {{ $member->name }} &middot; Joined: {{ $member->joined_on->format('M j, Y') }}</div>

    <p>In consideration of being permitted to use the facilities and services of {{ $organization->name }}
    ("the Gym"), I, the undersigned member, acknowledge and agree to the following:</p>

    <p>1. I understand that participation in physical exercise and the use of gym equipment carries inherent
    risks of injury, and I voluntarily assume all such risks.</p>

    <p>2. I release and hold harmless {{ $organization->name }}, its owners, staff, and instructors from any
    claims, liabilities, or damages arising from my use of the facility, except where caused by gross
    negligence or willful misconduct.</p>

    <p>3. I confirm that I am physically fit to participate in gym activities, or have consulted a physician
    where necessary, and that I will follow all posted safety rules and staff instructions.</p>

    <p>4. I understand my membership package and payment terms were explained to me before enrollment, and
    that an invoice for my enrollment payment has been (or will be) provided separately.</p>

    <div class="sign-block">
        <div>
            @if ($member->waiver_signature_path)
                <img src="{{ $member->waiver_signature_path }}" class="signature-img" alt="Signature">
            @endif
            <div class="sign-line">
                Member signature
                @if ($member->waiver_signed_at)
                    &middot; signed {{ $member->waiver_signed_at->format('M j, Y g:ia') }}
                @else
                    &middot; sign and return to {{ $organization->name }}
                @endif
            </div>
        </div>
        <div>
            <div class="sign-line" style="margin-top:54px;">Date</div>
        </div>
    </div>

    <div class="footer">{{ config('core-saas.branding.footer') }}</div>
</body>
</html>
