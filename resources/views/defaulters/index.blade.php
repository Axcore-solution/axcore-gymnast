@extends('layouts.app')
@section('title', 'Defaulters')
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); $sym = \App\Support\Money::symbol(); @endphp
<div class="page-head" data-animate>
  <div><h1>Defaulters</h1><p>Who hasn't paid, and whose package ends this week. As of {{ today()->format('M j, Y') }}.</p></div>
  <div class="page-actions"><x-export-menu dataset="defaulters" /></div>
</div>

<div class="grid grid-3" style="margin-bottom:18px">
  <x-kpi label="Overdue members" :value="$overdue->count()" icon="alert" :tone="$overdue->count() ? 'red' : 'green'" :alert="$overdue->count() > 0" :i="1" :hint="$overdue->count() ? 'Oldest is '.$oldest.' days late' : 'Everyone is paid up'" />
  <x-kpi label="Waiting to be collected" :value="$owed" :prefix="$sym" :decimals="2" icon="banknote" tone="amber" :i="2" hint="Based on each member's package price" />
  <x-kpi label="Ending this week" :value="$expiring->count()" icon="hourglass" tone="indigo" :i="3" hint="Fixed-term packages ending in 7 days" />
</div>

<section class="card" data-animate style="--i:4;margin-bottom:18px">
  <div class="card-head"><div><h3>Overdue payments</h3><p>Record the payment once collected and the member drops off this list.</p></div></div>
  @if ($overdue->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>Member</th><th>Package</th><th>Was due</th><th>Late by</th><th class="num">Amount</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
          @foreach ($overdue as $m)
            <tr>
              <td class="primary"><a class="cell-user" href="{{ route('members.show', $m) }}"><x-avatar :name="$m->name" /><span style="min-width:0"><b>{{ $m->name }}</b><small>{{ $m->code() }}{{ $m->phone ? ' · '.$m->phone : '' }}</small></span></a></td>
              <td data-label="Package">{{ $m->package?->name ?? 'No package' }}</td>
              <td data-label="Was due" class="nowrap">{{ $m->next_due_on->format('M j, Y') }}</td>
              <td data-label="Late by"><span class="badge {{ $m->daysOverdue() > 14 ? 'badge-danger' : 'badge-warning' }}">{{ $m->daysOverdue() }} days</span></td>
              <td data-label="Amount" class="num"><b>{{ $money(($m->package?->price_cents ?? 0) / 100) }}</b></td>
              <td>
                <div class="row-actions">
                  @if ($m->phone)<a class="btn btn-ghost btn-sm btn-icon" href="tel:{{ preg_replace('/[^0-9+]/', '', $m->phone) }}" title="Call" aria-label="Call {{ $m->name }}"><x-icon name="phone" :size="16" /></a>@endif
                  @if ($m->email)<a class="btn btn-ghost btn-sm btn-icon" href="mailto:{{ $m->email }}?subject={{ rawurlencode('Your membership payment at '.$org->name) }}" title="Email" aria-label="Email {{ $m->name }}"><x-icon name="mail" :size="16" /></a>@endif
                  @if ($m->package)
                    <form method="POST" action="{{ route('members.record-payment', $m) }}" data-confirm="Record {{ $money($m->package->price()) }} from {{ $m->name }} and move their next due date forward?" data-confirm-title="Record payment" data-confirm-label="Record payment" data-confirm-tone="primary">
                      @csrf
                      <button type="submit" class="btn btn-primary btn-sm"><x-icon name="check" :size="15" /> Paid</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <x-empty-state icon="check-circle" title="Nobody is overdue" text="Nice work. Every active member is paid up." />
  @endif
</section>

<section class="card" data-animate style="--i:5">
  <div class="card-head"><div><h3>Ending in the next 7 days</h3><p>A good moment to offer a renewal.</p></div></div>
  @if ($expiring->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>Member</th><th>Package</th><th>Ends</th><th>Days left</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
          @foreach ($expiring as $m)
            <tr>
              <td class="primary"><a class="cell-user" href="{{ route('members.show', $m) }}"><x-avatar :name="$m->name" /><span style="min-width:0"><b>{{ $m->name }}</b><small>{{ $m->code() }}{{ $m->phone ? ' · '.$m->phone : '' }}</small></span></a></td>
              <td data-label="Package">{{ $m->package?->name ?? 'No package' }}</td>
              <td data-label="Ends" class="nowrap">{{ $m->package_ends_on->format('M j, Y') }}</td>
              <td data-label="Days left"><span class="badge badge-warning">{{ today()->diffInDays($m->package_ends_on) }} days</span></td>
              <td><div class="row-actions"><a class="btn btn-secondary btn-sm" href="{{ route('members.show', $m) }}">Renew <x-icon name="chevron-right" :size="15" /></a></div></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <x-empty-state icon="hourglass" title="Nothing ends this week" />
  @endif
</section>
@endsection
