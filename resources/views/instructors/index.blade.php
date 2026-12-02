@extends('layouts.app')
@section('title', 'Instructors')
@section('content')
@php $money = fn ($v) => \App\Support\Money::format($v); @endphp
<div class="page-head" data-animate>
  <div><h1>Instructors</h1><p>Your team and what they're paid. Recording pay adds it to your salary expenses.</p></div>
  <div class="page-actions">
    <x-export-menu dataset="instructors" />
    <a href="{{ route('instructors.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Add instructor</a>
  </div>
</div>

<div class="grid grid-3" style="margin-bottom:18px">
  <x-kpi label="Active instructors" :value="$instructors->where('active', true)->count()" icon="dumbbell" tone="indigo" :i="1" />
  <x-kpi label="Monthly payroll" :value="$payroll" :prefix="\App\Support\Money::symbol()" :decimals="2" icon="wallet" tone="teal" :i="2" hint="Weekly pay converted to a monthly figure" />
  <x-kpi label="Paid this month" :value="count($paidThisMonth)" icon="check-circle" tone="green" :i="3" :hint="'of '.$instructors->where('active', true)->count().' active instructors'" />
</div>

<section class="card" data-animate style="--i:4">
  @if ($instructors->isEmpty())
    <x-empty-state icon="dumbbell" title="Add your team" text="Add instructors with their pay so payroll shows up in your accounts.">
      <a href="{{ route('instructors.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Add instructor</a>
    </x-empty-state>
  @else
    <div class="table-wrap">
      <table class="table responsive">
        <thead><tr><th>Instructor</th><th>Pay</th><th>Per month</th><th>Hired</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
        <tbody>
          @foreach ($instructors as $ins)
            @php $paid = in_array('Pay: '.$ins->name, $paidThisMonth, true); @endphp
            <tr>
              <td class="primary"><span class="cell-user"><x-avatar :name="$ins->name" /><span style="min-width:0"><b>{{ $ins->name }}</b><small>{{ $ins->email ?: ($ins->phone ?: 'No contact details') }}</small></span></span></td>
              <td data-label="Pay" class="nowrap"><b>{{ $money($ins->pay()) }}</b> <span class="muted">/ {{ $ins->pay_frequency === 'weekly' ? 'week' : 'month' }}</span></td>
              <td data-label="Per month" class="nowrap">{{ $money(\App\Http\Controllers\InstructorController::monthly($ins)) }}</td>
              <td data-label="Hired" class="nowrap">{{ $ins->hired_on->format('M j, Y') }}</td>
              <td data-label="Status">
                @if (! $ins->active)<span class="badge badge-neutral">Inactive</span>
                @elseif ($paid)<span class="badge badge-success">Paid this month</span>
                @else<span class="badge badge-info">Active</span>@endif
              </td>
              <td>
                <div class="row-actions">
                  @if ($ins->active)
                    <form method="POST" action="{{ route('instructors.record-pay', $ins) }}" data-confirm="Add {{ $money($ins->pay()) }} for {{ $ins->name }} to this month's salary expenses?" data-confirm-title="Record pay" data-confirm-label="Record pay" data-confirm-tone="primary">
                      @csrf
                      <button type="submit" class="btn btn-secondary btn-sm"><x-icon name="banknote" :size="15" /> Record pay</button>
                    </form>
                  @endif
                  <a href="{{ route('instructors.edit', $ins) }}" class="btn btn-ghost btn-sm btn-icon" title="Edit" aria-label="Edit {{ $ins->name }}"><x-icon name="edit" :size="16" /></a>
                  <form method="POST" action="{{ route('instructors.destroy', $ins) }}" @if ($ins->active) data-confirm="{{ $ins->name }} will be hidden from payroll totals. You can reactivate them any time." data-confirm-title="Mark inactive?" data-confirm-label="Mark inactive" @endif>
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-ghost btn-sm btn-icon" title="{{ $ins->active ? 'Mark inactive' : 'Reactivate' }}" aria-label="{{ $ins->active ? 'Mark inactive' : 'Reactivate' }}"><x-icon :name="$ins->active ? 'ban' : 'refresh'" :size="16" /></button>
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
