@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Packages</h1>
  <a href="{{ route('packages.create') }}" class="btn btn-primary">New Package</a>
</div>
<div class="card">
  <table>
    <thead><tr><th>Name</th><th>Price</th><th>Duration</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse ($packages as $package)
        <tr>
          <td>{{ $package->name }}</td>
          <td>${{ number_format($package->price(), 2) }}</td>
          <td>{{ $package->duration_months == 1 ? 'Monthly' : $package->duration_months.' months' }}</td>
          <td><span class="badge badge-{{ $package->active ? 'ok' : 'danger' }}">{{ $package->active ? 'Active' : 'Inactive' }}</span></td>
          <td style="text-align:right;">
            <a href="{{ route('packages.edit', $package) }}" class="btn btn-ghost" style="padding:6px 10px;">Edit</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="5">No packages yet. Create your first membership package.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
