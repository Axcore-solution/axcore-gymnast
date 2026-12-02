@extends('layouts.app')
@section('title', __('Accounting'))
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); $sym = \App\Support\Money::symbol(); @endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('Accounting') }}</h1><p>{{ __('Every payment and expense in one ledger.') }} {{ $period->label() }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="ledger" :params="['period' => $period->key]" :label="__('Export ledger')" />
    <a href="{{ route('accounting.report', ['period' => $period->key]) }}" class="btn btn-secondary"><x-icon name="chart" :size="17" /> {{ __('Reports') }}</a>
  </div>
</div>

<div style="margin-bottom:16px" data-animate>@include('accounting.partials.period-tabs')</div>

<div class="grid grid-3" style="margin-bottom:18px">
  <x-kpi :label="__('Money in')" :value="$moneyIn" money icon="trending-up" tone="green" :i="1" :hint="__('Membership payments')" />
  <x-kpi :label="__('Money out')" :value="$moneyOut" money icon="trending-down" tone="red" :i="2" :hint="__('Expenses and salaries')" />
  <x-kpi :label="__('Net')" :value="$moneyIn - $moneyOut" money icon="wallet" :tone="$moneyIn - $moneyOut >= 0 ? 'teal' : 'amber'" :i="3" :hint="__(':count entries in this period', ['count' => $entryCount])" />
</div>

<div class="grid grid-main">
  <section class="card" data-animate style="--i:4">
    <div class="card-head"><div><h3>{{ __('Ledger') }}</h3><p>{{ $entryCount > 60 ? __('Newest first, showing the latest 60. Export for the full list.') : __('Newest first') }}</p></div></div>
    <div class="list">
      @forelse ($entries as $e)
        <div class="list-item">
          <span class="icon-chip {{ $e->type === 'in' ? 'green' : 'red' }}"><x-icon :name="$e->type === 'in' ? 'trending-up' : 'trending-down'" :size="17" /></span>
          <div class="grow"><b>{{ \App\Support\Fmt::ledger($e->title) }}</b><small>{{ \App\Support\Fmt::ledger($e->sub) }} · {{ \App\Support\Fmt::date($e->date) }}</small></div>
          @if ($e->invoice)
            <a class="btn btn-ghost btn-sm btn-icon" href="{{ route('invoices.show', $e->invoice) }}" target="_blank" rel="noopener" title="{{ __('Invoice') }}" aria-label="{{ __('Invoice') }}"><x-icon name="receipt" :size="16" /></a>
          @endif
          <span class="amt" style="color:{{ $e->type === 'in' ? 'var(--green-700)' : 'var(--red-600)' }}">{{ $e->type === 'in' ? '+' : '-' }}{{ $money($e->amount) }}</span>
        </div>
      @empty
        <x-empty-state icon="wallet" :title="__('Nothing in this period')" :text="__('Payments from enrollments and renewals, and any expenses you record, show up here.')" />
      @endforelse
    </div>
  </section>

  <section class="card" id="expense" data-animate style="--i:5">
    <div class="card-head">
      <div><h3>{{ __('Record an expense') }}</h3><p>{{ __('Rent, bills, equipment, salaries...') }}</p></div>
      <x-export-menu dataset="expenses" :params="['period' => $period->key]" :label="__('Expenses')" />
    </div>
    <form method="POST" action="{{ route('accounting.expenses.store') }}" novalidate>
      @csrf
      <div class="card-body">
        <div class="fields" style="grid-template-columns:1fr">
          <div class="field">
            <label class="label" for="category">{{ __('Category') }}</label>
            <select class="select" id="category" name="category">
              @foreach ($categories as $key => $label)
                <option value="{{ $key }}" @selected(old('category') === $key)>{{ __($label) }}</option>
              @endforeach
            </select>
          </div>
          <div class="field @error('amount') has-error @enderror">
            <label class="label" for="amount">{{ __('Amount') }}</label>
            <div class="input-group"><span class="lead">{{ $sym }}</span><input class="input" id="amount" name="amount" type="number" step="0.01" min="0" inputmode="decimal" value="{{ old('amount') }}" required placeholder="0.00"></div>
            @error('amount')<span class="error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label class="label" for="description">{{ __('Description') }} <span class="opt">{{ __('(optional)') }}</span></label>
            <input class="input" id="description" name="description" value="{{ old('description') }}" placeholder="{{ __('e.g. December rent') }}">
          </div>
          <div class="field @error('spent_on') has-error @enderror">
            <label class="label" for="spent_on">{{ __('Date') }}</label>
            <input class="input" id="spent_on" type="date" name="spent_on" value="{{ old('spent_on', now()->toDateString()) }}" required>
          </div>
        </div>
      </div>
      <div class="form-actions"><button type="submit" class="btn btn-primary btn-block"><x-icon name="plus" :size="17" /> {{ __('Add expense') }}</button></div>
    </form>
  </section>
</div>
@endsection
