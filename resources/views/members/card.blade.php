@extends('layouts.app')
@section('title', 'Membership card')
@push('head')
<style>
@include('core-saas::cards.styles')
.print-sheet .row{display:flex;gap:10mm;justify-content:center;align-items:flex-start;margin-top:12mm}
.print-sheet .cut{outline:.3mm dashed #9aa0b4;outline-offset:1.5mm}
.print-sheet .note{font:500 9pt var(--font-body);color:#646a85;text-align:center;margin-top:8mm}
@media print{
  @page{size:A4 portrait;margin:12mm}
  .print-sheet{display:block !important}
  .card-stage,.card-tips,.page-head,.back-link{display:none !important}
  .axc-card{-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style>
@endpush
@section('content')
<a href="{{ route('members.show', $member) }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ $member->name }}</a>
<div class="page-head" data-animate>
  <div><h1>Membership card</h1><p>{{ $member->name }} · {{ $member->code() }}</p></div>
  <div class="page-actions">
    <a class="btn btn-secondary" href="{{ route('members.card.pdf', $member) }}" target="_blank" rel="noopener"><x-icon name="eye" :size="17" /> Open PDF</a>
    <a class="btn btn-secondary" href="{{ route('members.card.pdf', ['member' => $member, 'download' => 1]) }}"><x-icon name="download" :size="17" /> Download PDF</a>
    <button class="btn btn-primary" type="button" data-print><x-icon name="printer" :size="17" /> Print card</button>
  </div>
</div>

<section class="card no-print" data-animate style="--i:1">
  <div class="card-stage">
    <div>
      <div class="card-frame">@include('core-saas::cards.front')</div>
      <div class="card-caption">Front</div>
    </div>
    <div>
      <div class="card-frame">@include('core-saas::cards.back')</div>
      <div class="card-caption">Back</div>
    </div>
  </div>
  <div class="card-tips" style="border-top:1px solid var(--ink-100);padding:16px 22px;display:flex;gap:22px;flex-wrap:wrap;font-size:13px;color:var(--ink-500)">
    <span style="display:inline-flex;gap:8px;align-items:center"><x-icon name="printer" :size="16" /> <b>Print</b> puts both sides on an A4 sheet at real card size, with cut lines.</span>
    <span style="display:inline-flex;gap:8px;align-items:center"><x-icon name="id-card" :size="16" /> The <b>PDF</b> is exact card size (85.6 x 54 mm) for PVC card printers.</span>
    <span style="display:inline-flex;gap:8px;align-items:center"><x-icon name="qr" :size="16" /> The <b>QR code</b> opens this member's profile for your staff, or a validity check for anyone else.</span>
  </div>
</section>

<div class="print-sheet" aria-hidden="true">
  <div class="row">
    <div class="cut">@include('core-saas::cards.front')</div>
    <div class="cut">@include('core-saas::cards.back')</div>
  </div>
  <p class="note">{{ $org->name }} · {{ $member->name }} · {{ $member->code() }} · Cut along the dashed lines</p>
</div>
@endsection
