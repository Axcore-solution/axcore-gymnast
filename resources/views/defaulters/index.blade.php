@extends('layouts.app')
@section('title', __('Defaulters'))
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); $sym = \App\Support\Money::symbol(); @endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('Defaulters') }}</h1><p>{{ __("Who hasn't paid, and whose package ends this week.") }} {{ __('As of :date.', ['date' => \App\Support\Fmt::date(today())]) }}</p></div>
  <div class="page-actions"><x-export-menu dataset="defaulters" /></div>
</div>

<div class="grid grid-3" style="margin-bottom:18px">
  <x-kpi :label="__('Overdue members')" :value="$overdue->count()" icon="alert" :tone="$overdue->count() ? 'red' : 'green'" :alert="$overdue->count() > 0" :i="1" :hint="$overdue->count() ? __('Oldest is :days days late', ['days' => $oldest]) : __('Everyone is paid up')" />
  <x-kpi :label="__('Waiting to be collected')" :value="$owed" money icon="banknote" tone="amber" :i="2" :hint="__('Based on each member\'s package price')" />
  <x-kpi :label="__('Ending this week')" :value="$expiring->count()" icon="hourglass" tone="indigo" :i="3" :hint="__('Fixed-term packages ending in 7 days')" />
</div>

<section class="card" data-animate style="--i:4;margin-bottom:18px">
  <div class="card-head"><div><h3>{{ __('Overdue payments') }}</h3><p>{{ __('Record the payment once collected and the member drops off this list.') }}</p></div></div>
  @if ($overdue->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>{{ __('Member') }}</th><th>{{ __('Package') }}</th><th>{{ __('Was due') }}</th><th>{{ __('Late by') }}</th><th class="num">{{ __('Amount') }}</th><th><span class="sr-only">{{ __('Actions') }}</span></th></tr></thead>
        <tbody>
          @foreach ($overdue as $m)
            <tr>
              <td class="primary"><a class="cell-user" href="{{ route('members.show', $m) }}"><x-avatar :name="$m->name" /><span style="min-width:0"><b>{{ $m->name }}</b><small>{{ $m->code() }}{{ $m->phone ? ' · '.$m->phone : '' }}</small></span></a></td>
              <td data-label="{{ __('Package') }}">{{ $m->package?->name ?? __('No package') }}</td>
              <td data-label="{{ __('Was due') }}" class="nowrap">{{ \App\Support\Fmt::date($m->next_due_on) }}</td>
              <td data-label="{{ __('Late by') }}"><span class="badge {{ $m->daysOverdue() > 14 ? 'badge-danger' : 'badge-warning' }}">{{ __(':count days', ['count' => $m->daysOverdue()]) }}</span></td>
              <td data-label="{{ __('Amount') }}" class="num"><b>{{ $money(($m->package?->price_cents ?? 0) / 100) }}</b></td>
              <td>
                <div class="row-actions">
                  @if ($m->phone)<a class="btn btn-ghost btn-sm btn-icon" href="tel:{{ preg_replace('/[^0-9+]/', '', $m->phone) }}" title="{{ __('Call') }}" aria-label="{{ __('Call :name', ['name' => $m->name]) }}"><x-icon name="phone" :size="16" /></a>@endif
                  @if ($m->email)<a class="btn btn-ghost btn-sm btn-icon" href="mailto:{{ $m->email }}?subject={{ rawurlencode(__('Your membership payment at :org', ['org' => $org->name])) }}" title="{{ __('Email') }}" aria-label="{{ __('Email :name', ['name' => $m->name]) }}"><x-icon name="mail" :size="16" /></a>@endif
                  @if ($m->package)
                    <form method="POST" action="{{ route('members.record-payment', $m) }}" data-confirm="{{ __('Record :amount from :name and move their next due date forward?', ['amount' => $money($m->package->price()), 'name' => $m->name]) }}" data-confirm-title="{{ __('Record payment') }}" data-confirm-label="{{ __('Record payment') }}" data-confirm-tone="primary">
                      @csrf
                      <button type="submit" class="btn btn-primary btn-sm"><x-icon name="check" :size="15" /> {{ __('Paid') }}</button>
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
    <x-empty-state icon="check-circle" :title="__('Nobody is overdue')" :text="__('Nice work. Every active member is paid up.')" />
  @endif
</section>

<section class="card" data-animate style="--i:5">
  <div class="card-head"><div><h3>{{ __('Ending in the next 7 days') }}</h3><p>{{ __('A good moment to offer a renewal.') }}</p></div></div>
  @if ($expiring->count())
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>{{ __('Member') }}</th><th>{{ __('Package') }}</th><th>{{ __('Ends') }}</th><th>{{ __('Days left') }}</th><th><span class="sr-only">{{ __('Actions') }}</span></th></tr></thead>
        <tbody>
          @foreach ($expiring as $m)
            <tr>
              <td class="primary"><a class="cell-user" href="{{ route('members.show', $m) }}"><x-avatar :name="$m->name" /><span style="min-width:0"><b>{{ $m->name }}</b><small>{{ $m->code() }}{{ $m->phone ? ' · '.$m->phone : '' }}</small></span></a></td>
              <td data-label="{{ __('Package') }}">{{ $m->package?->name ?? __('No package') }}</td>
              <td data-label="{{ __('Ends') }}" class="nowrap">{{ \App\Support\Fmt::date($m->package_ends_on) }}</td>
              <td data-label="{{ __('Days left') }}"><span class="badge badge-warning">{{ __(':count days', ['count' => today()->diffInDays($m->package_ends_on)]) }}</span></td>
              <td><div class="row-actions"><a class="btn btn-secondary btn-sm" href="{{ route('members.show', $m) }}">{{ __('Renew') }} <x-icon name="chevron-right" :size="15" /></a></div></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <x-empty-state icon="hourglass" :title="__('Nothing ends this week')" />
  @endif
</section>
@endsection
