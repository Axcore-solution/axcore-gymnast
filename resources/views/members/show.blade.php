@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>{{ $member->name }}</h1>
  <div>
    <span class="badge badge-{{ $member->status === 'active' ? 'ok' : 'danger' }}">{{ ucfirst($member->status) }}</span>
    @if ($member->isDefaulter())<span class="badge badge-danger">Overdue</span>@endif
    @if ($member->isExpiringSoon())<span class="badge badge-warn">Expiring Soon</span>@endif
  </div>
</div>

<div class="form-row" style="margin-bottom:20px;">
  <div class="card">
    <h3 style="margin-top:0;">Details</h3>
    <p><strong>Email:</strong> {{ $member->email ?: '-' }}<br>
       <strong>Phone:</strong> {{ $member->phone ?: '-' }}<br>
       <strong>Package:</strong> {{ $member->package?->name ?? '-' }}<br>
       <strong>Joined:</strong> {{ $member->joined_on->format('M j, Y') }}<br>
       <strong>Next due:</strong> {{ $member->next_due_on?->format('M j, Y') ?? '-' }}<br>
       @if ($member->package_ends_on)
         <strong>Package ends:</strong> {{ $member->package_ends_on->format('M j, Y') }}<br>
       @endif
       <strong>Waiver:</strong> {{ $member->waiver_signed_at ? 'Signed digitally on '.$member->waiver_signed_at->format('M j, Y') : 'Not signed digitally (printed copy expected)' }}
    </p>
  </div>
  <div class="card">
    <h3 style="margin-top:0;">Documents</h3>
    <p>
      <a href="{{ route('members.waiver', $member) }}" target="_blank" class="btn btn-ghost" style="margin-right:8px; margin-bottom:8px;">View Waiver</a>
      <a href="{{ route('members.card', $member) }}" target="_blank" class="btn btn-ghost" style="margin-bottom:8px;">Membership Card</a>
    </p>
    @if ($member->status === 'active')
      <form method="POST" action="{{ route('members.record-payment', $member) }}" style="margin-top:10px;">
        @csrf
        <button type="submit" class="btn btn-primary">Record Payment (Renew)</button>
      </form>
      <form method="POST" action="{{ route('members.cancel', $member) }}" style="margin-top:10px;" onsubmit="return confirm('Cancel this membership?');">
        @csrf
        <button type="submit" class="btn btn-danger">Cancel Membership</button>
      </form>
    @endif
  </div>
</div>

<div class="card">
  <h3 style="margin-top:0;">Payment History</h3>
  <table>
    <thead><tr><th>Date</th><th>Description</th><th>Amount</th><th></th></tr></thead>
    <tbody>
      @forelse ($member->organization->transactions()->where('reference_type', \App\Models\Member::class)->where('reference_id', $member->id)->latest('occurred_on')->get() as $transaction)
        <tr>
          <td>{{ $transaction->occurred_on->format('M j, Y') }}</td>
          <td>{{ $transaction->description }}</td>
          <td>${{ number_format($transaction->amount(), 2) }}</td>
          <td><a href="{{ route('invoices.show', $transaction) }}" target="_blank">Invoice</a></td>
        </tr>
      @empty
        <tr><td colspan="4">No payments recorded yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
