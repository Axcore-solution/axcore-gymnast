<!DOCTYPE html>
<html lang="{{ \Axcore\CoreSaas\Support\Locales::htmlLang() }}">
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
  'docTitle' => __('Liability Waiver'),
  'docLines' => [__('Member :code', ['code' => $member->code()]), __('Joined :date', ['date' => \App\Support\Fmt::date($member->joined_on)])],
  'badge' => $member->waiver_signed_at ? ['text' => mb_strtoupper(__('Signed')), 'tone' => 'ok'] : ['text' => mb_strtoupper(__('To be signed')), 'tone' => 'warn'],
])

<table style="margin-top:8mm">
  <tr>
    <td style="width:50%;padding-right:3mm">
      <div class="panel">
        <div class="lbl">{{ __('Member') }}</div>
        <div style="font-size:10pt;line-height:13pt;font-weight:600;margin-top:1mm">{{ $member->name }}</div>
        <div class="muted" style="font-size:7.8pt;line-height:10.5pt">{{ implode('  ·  ', array_filter([$member->email, $member->phone])) ?: __('No contact details on file') }}</div>
      </div>
    </td>
    <td style="width:50%;padding-left:3mm">
      <div class="panel">
        <div class="lbl">{{ __('Membership') }}</div>
        <div style="font-size:10pt;line-height:13pt;font-weight:600;margin-top:1mm">{{ $member->package?->name ?? __('No package') }}</div>
        <div class="muted" style="font-size:7.8pt;line-height:10.5pt">{{ __('Start :date', ['date' => \App\Support\Fmt::date($member->package_starts_on ?? $member->joined_on)]) }}@if ($member->package_ends_on) · {{ __('ends :date', ['date' => \App\Support\Fmt::date($member->package_ends_on)]) }}@endif</div>
      </div>
    </td>
  </tr>
</table>

<div class="section-title">{{ __('Release of liability') }}</div>
<div class="clause">{!! __('In consideration of being allowed to use the facilities, equipment and services of :org ("the Gym"), I, the member named above, acknowledge and agree to the following.', ['org' => '<b>'.e($org->name).'</b>']) !!}</div>
<div class="clause"><b>{{ __('1. Assumption of risk.') }}</b> {{ __('I understand that physical exercise and the use of gym equipment carry an inherent risk of injury. I take part voluntarily and accept these risks.') }}</div>
<div class="clause"><b>{{ __('2. Release.') }}</b> {{ __('I release and hold harmless :org, its owners, staff and instructors from any claim, liability or damage arising from my use of the facility, except where caused by gross negligence or wilful misconduct.', ['org' => $org->name]) }}</div>
<div class="clause"><b>{{ __('3. Fitness to train.') }}</b> {{ __('I confirm that I am physically able to take part in gym activities, or that I have consulted a doctor where needed, and I will follow the posted safety rules and staff instructions.') }}</div>
<div class="clause"><b>{{ __('4. Membership terms.') }}</b> {{ __('My package and payment terms were explained to me before enrolling. Invoices for my payments are provided separately.') }}</div>
<div class="clause"><b>{{ __('5. Personal data.') }}</b> {{ __('I agree that :org may keep the details on this form to manage my membership.', ['org' => $org->name]) }}</div>

<table class="sign" style="margin-top:14mm">
  <tr>
    <td style="width:58%;padding-right:8mm">
      <div class="sigbox">@if ($signature)<img src="{{ $signature }}" alt="{{ __('Signature') }}">@endif</div>
      <div class="signote">{{ __('Member signature') }}{{ $member->waiver_signed_at ? ' · '.__('signed electronically on :date', ['date' => \App\Support\Fmt::date($member->waiver_signed_at).' '.__('at').' '.\App\Support\Fmt::time($member->waiver_signed_at)]) : '' }}</div>
    </td>
    <td>
      <div class="sigbox" style="height:auto;padding-bottom:1mm;font-size:9pt;line-height:12pt">{{ \App\Support\Fmt::date($member->waiver_signed_at) }}</div>
      <div class="signote">{{ __('Date') }}</div>
    </td>
  </tr>
</table>
</body>
</html>
