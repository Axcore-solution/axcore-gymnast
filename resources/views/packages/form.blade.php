@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>{{ $package->exists ? 'Edit Package' : 'New Package' }}</h1>
</div>
<div class="card" style="max-width:480px;">
  <form method="POST" action="{{ $package->exists ? route('packages.update', $package) : route('packages.store') }}">
    @csrf
    @if ($package->exists) @method('PUT') @endif

    <label for="name">Package name</label>
    <input id="name" name="name" value="{{ old('name', $package->name) }}" required>
    @error('name')<div class="err">{{ $message }}</div>@enderror

    <label for="price">Price (USD)</label>
    <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $package->exists ? $package->price() : '') }}" required>
    @error('price')<div class="err">{{ $message }}</div>@enderror

    <label for="duration_months">Duration (months) &mdash; use 1 for an ongoing monthly package</label>
    <input id="duration_months" name="duration_months" type="number" min="1" max="36" value="{{ old('duration_months', $package->duration_months ?: 1) }}" required>
    @error('duration_months')<div class="err">{{ $message }}</div>@enderror

    <button type="submit" class="btn btn-primary" style="margin-top:18px;">Save Package</button>
  </form>
</div>
@endsection
