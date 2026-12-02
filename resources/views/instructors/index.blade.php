@extends('layouts.app')
@section('title', __('Instructors'))
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); @endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('Instructors') }}</h1><p>{{ __('Your team and what they\'re paid. Recording pay adds it to your salary expenses.') }}</p></div>
  <div class="page-actions">
    <x-export-menu dataset="instructors" />
    <a href="{{ route('instructors.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('Add instructor') }}</a>
  </div>
</div>

<div class="grid grid-3" style="margin-bottom:18px">
  <x-kpi :label="__('Active instructors')" :value="$instructors->where('active', true)->count()" icon="dumbbell" tone="indigo" :i="1" />
  <x-kpi :label="__('Monthly payroll')" :value="$payroll" money icon="wallet" tone="teal" :i="2" :hint="__('Weekly pay converted to a monthly figure')" />
  <x-kpi :label="__('Paid this month')" :value="count($paidThisMonth)" icon="check-circle" tone="green" :i="3" :hint="__('of :count active instructors', ['count' => $instructors->where('active', true)->count()])" />
</div>

<section class="card" data-animate style="--i:4">
  @if ($instructors->isEmpty())
    <x-empty-state icon="dumbbell" :title="__('Add your team')" :text="__('Add instructors with their pay so payroll shows up in your accounts.')">
      <a href="{{ route('instructors.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('Add instructor') }}</a>
    </x-empty-state>
  @else
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>{{ __('Instructor') }}</th><th>{{ __('Pay') }}</th><th>{{ __('Per month') }}</th><th>{{ __('Hired') }}</th><th>{{ __('Status') }}</th><th><span class="sr-only">{{ __('Actions') }}</span></th></tr></thead>
        <tbody>
          @foreach ($instructors as $ins)
            @php $paid = in_array('Pay: '.$ins->name, $paidThisMonth, true); @endphp
            <tr>
              <td class="primary"><span class="cell-user"><x-avatar :name="$ins->name" /><span style="min-width:0"><b>{{ $ins->name }}</b><small>{{ $ins->email ?: ($ins->phone ?: __('No contact details')) }}</small></span></span></td>
              <td data-label="{{ __('Pay') }}" class="nowrap"><b>{{ $money($ins->pay()) }}</b> <span class="muted">/ {{ $ins->pay_frequency === 'weekly' ? __('week') : __('month') }}</span></td>
              <td data-label="{{ __('Per month') }}" class="nowrap">{{ $money(\App\Http\Controllers\InstructorController::monthly($ins)) }}</td>
              <td data-label="{{ __('Hired') }}" class="nowrap">{{ \App\Support\Fmt::date($ins->hired_on) }}</td>
              <td data-label="{{ __('Status') }}">
                @if (! $ins->active)<span class="badge badge-neutral">{{ __('Inactive') }}</span>
                @elseif ($paid)<span class="badge badge-success">{{ __('Paid this month') }}</span>
                @else<span class="badge badge-info">{{ __('Active') }}</span>@endif
              </td>
              <td>
                <div class="row-actions">
                  @if ($ins->active)
                    <form method="POST" action="{{ route('instructors.record-pay', $ins) }}" data-confirm="{{ __("Add :amount for :name to this month's salary expenses?", ['amount' => $money($ins->pay()), 'name' => $ins->name]) }}" data-confirm-title="{{ __('Record pay') }}" data-confirm-label="{{ __('Record pay') }}" data-confirm-tone="primary">
                      @csrf
                      <button type="submit" class="btn btn-secondary btn-sm"><x-icon name="banknote" :size="15" /> {{ __('Record pay') }}</button>
                    </form>
                  @endif
                  <a href="{{ route('instructors.edit', $ins) }}" class="btn btn-ghost btn-sm btn-icon" title="{{ __('Edit') }}" aria-label="{{ __('Edit :name', ['name' => $ins->name]) }}"><x-icon name="edit" :size="16" /></a>
                  <form method="POST" action="{{ route('instructors.destroy', $ins) }}" @if ($ins->active) data-confirm="{{ $ins->name }} will be hidden from payroll totals. You can reactivate them any time." data-confirm-title="Mark inactive?" data-confirm-label="Mark inactive" @endif>
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-ghost btn-sm btn-icon" title="{{ $ins->active ? __('Mark inactive') : __('Reactivate') }}" aria-label="{{ $ins->active ? __('Mark inactive') : __('Reactivate') }}"><x-icon :name="$ins->active ? 'ban' : 'refresh'" :size="16" /></button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</section>
@endsection
