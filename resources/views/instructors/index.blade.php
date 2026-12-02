@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Instructors</h1>
  <a href="{{ route('instructors.create') }}" class="btn btn-primary">Add Instructor</a>
</div>
<div class="card">
  <table>
    <thead><tr><th>Name</th><th>Contact</th><th>Pay</th><th>Hired</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse ($instructors as $instructor)
        <tr>
          <td>{{ $instructor->name }}</td>
          <td>{{ $instructor->email ?: $instructor->phone ?: '-' }}</td>
          <td>${{ number_format($instructor->pay(), 2) }} / {{ $instructor->pay_frequency }}</td>
          <td>{{ $instructor->hired_on->format('M j, Y') }}</td>
          <td><span class="badge badge-{{ $instructor->active ? 'ok' : 'danger' }}">{{ $instructor->active ? 'Active' : 'Inactive' }}</span></td>
          <td style="text-align:right; white-space:nowrap;">
            <form method="POST" action="{{ route('instructors.record-pay', $instructor) }}" style="display:inline;" onsubmit="return confirm('Record this pay as an expense today?');">
              @csrf
              <button type="submit" class="btn btn-ghost" style="padding:6px 10px;">Record Pay</button>
            </form>
            <a href="{{ route('instructors.edit', $instructor) }}" class="btn btn-ghost" style="padding:6px 10px;">Edit</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="6">No instructors added yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
