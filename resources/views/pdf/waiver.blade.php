<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
@include('core-saas::pdf.partials.doc-styles')
.clause{margin-top:3.2mm;font-size:8.4pt;line-height:12.5pt;color:#2b3147}
.clause b{color:#10142a}
.sign td{vertical-align:bottom}
.sigbox{height:22mm;border-bottom:.35mm solid #10142a}
.sigbox img{height:18mm;width:auto}
.signote{font-size:6.8pt;line-height:9pt;color:#8a90a6;margin-top:1.2mm}
</style>
</head>
<body>
@include('core-saas::pdf.partials.doc-header', [
  'docTitle' => 'Liability Waiver',
  'docLines' => ['Member '.$member->code(), 'Joined '.$member->joined_on->format('M j, Y')],
  'badge' => $member->waiver_signed_at ? ['text' => 'SIGNED', 'tone' => 'ok'] : ['text' => 'TO BE SIGNED', 'tone' => 'warn'],
])

<table style="margin-top:8mm">
  <tr>
    <td style="width:50%;padding-right:3mm">
      <div class="panel">
        <div class="lbl">Member</div>
        <div style="font-size:10pt;line-height:13pt;font-weight:600;margin-top:1mm">{{ $member->name }}</div>
        <div class="muted" style="font-size:7.8pt;line-height:10.5pt">{{ implode('  ·  ', array_filter([$member->email, $member->phone])) ?: 'No contact details on file' }}</div>
      </div>
    </td>
    <td style="width:50%;padding-left:3mm">
      <div class="panel">
        <div class="lbl">Membership</div>
        <div style="font-size:10pt;line-height:13pt;font-weight:600;margin-top:1mm">{{ $member->package?->name ?? 'No package' }}</div>
        <div class="muted" style="font-size:7.8pt;line-height:10.5pt">Start {{ $member->package_starts_on?->format('M j, Y') ?? $member->joined_on->format('M j, Y') }}@if ($member->package_ends_on) · ends {{ $member->package_ends_on->format('M j, Y') }}@endif</div>
      </div>
    </td>
  </tr>
</table>

<div class="section-title">Release of liability</div>
<div class="clause">In consideration of being allowed to use the facilities, equipment and services of <b>{{ $org->name }}</b> ("the Gym"), I, the member named above, acknowledge and agree to the following.</div>
<div class="clause"><b>1. Assumption of risk.</b> I understand that physical exercise and the use of gym equipment carry an inherent risk of injury. I take part voluntarily and accept these risks.</div>
<div class="clause"><b>2. Release.</b> I release and hold harmless {{ $org->name }}, its owners, staff and instructors from any claim, liability or damage arising from my use of the facility, except where caused by gross negligence or wilful misconduct.</div>
<div class="clause"><b>3. Fitness to train.</b> I confirm that I am physically able to take part in gym activities, or that I have consulted a doctor where needed, and I will follow the posted safety rules and staff instructions.</div>
<div class="clause"><b>4. Membership terms.</b> My package and payment terms were explained to me before enrolling. Invoices for my payments are provided separately.</div>
<div class="clause"><b>5. Personal data.</b> I agree that {{ $org->name }} may keep the details on this form to manage my membership.</div>

<table class="sign" style="margin-top:14mm">
  <tr>
    <td style="width:58%;padding-right:8mm">
      <div class="sigbox">@if ($signature)<img src="{{ $signature }}" alt="Signature">@endif</div>
      <div class="signote">Member signature{{ $member->waiver_signed_at ? ' · signed electronically on '.$member->waiver_signed_at->format('M j, Y \a\t g:i A') : '' }}</div>
    </td>
    <td>
      <div class="sigbox" style="height:auto;padding-bottom:1mm;font-size:9pt;line-height:12pt">{{ $member->waiver_signed_at?->format('M j, Y') ?? '' }}</div>
      <div class="signote">Date</div>
    </td>
  </tr>
</table>
</body>
</html>
