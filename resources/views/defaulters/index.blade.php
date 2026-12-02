@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Defaulters</h1>
</div>

<div class="card" style="margin-bottom:20px;">
  <h3 style="margin-top:0; color:#b91c1c;">Overdue Payment ({{ $overdue->count() }})</h3>
  <table>
    <thead><tr><th>Name</th><th>Package</th><th>Was Due</th><th>Days Overdue</th><th></th></tr></thead>
    <tbody>
      @forelse ($overdue as $member)
        <tr>
          <td><a href="{{ route('members.show', $member) }}">{{ $member->name }}</a></td>
          <td>{{ $member->package?->name ?? '-' }}</td>
          <td>{{ $member->next_due_on->format('M j, Y') }}</td>
          <td>{{ $member->next_due_on->diffInDays(now()) }}</td>
          <td><a href="{{ route('members.show', $member) }}" class="btn btn-ghost" style="padding:6px 10px;">Collect Payment</a></td>
        </tr>
      @empty
        <tr><td colspan="5">No one is overdue. Nice.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="card">
  <h3 style="margin-top:0; color:#92400e;">Expiring Within 7 Days ({{ $expiringSoon->count() }})</h3>
  <table>
    <thead><tr><th>Name</th><th>Package</th><th>Expires</th><th></th></tr></thead>
    <tbody>
      @forelse ($expiringSoon as $member)
        <tr>
          <td><a href="{{ route('members.show', $member) }}">{{ $member->name }}</a></td>
          <td>{{ $member->package?->name ?? '-' }}</td>
          <td>{{ $member->package_ends_on->format('M j, Y') }}</td>
          <td><a href="{{ route('members.show', $member) }}" class="btn btn-ghost" style="padding:6px 10px;">Renew</a></td>
        </tr>
      @empty
        <tr><td colspan="4">Nothing expiring soon.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
