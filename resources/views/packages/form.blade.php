@extends('layouts.app')
@section('title', $package->exists ? 'Edit package' : 'New package')
@section('content')
<a href="{{ route('packages.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> Packages</a>
<div class="page-head" data-animate>
  <div><h1>{{ $package->exists ? 'Edit '.$package->name : 'New package' }}</h1><p>Price changes apply to new enrollments and renewals from now on.</p></div>
</div>

<form method="POST" action="{{ $package->exists ? route('packages.update', $package) : route('packages.store') }}" class="card form-card" data-animate style="--i:1" novalidate>
  @csrf
  @if ($package->exists) @method('PUT') @endif
  <div class="form-section">
    <div class="fields">
      <div class="field full @error('name') has-error @enderror">
        <label class="label" for="name">Package name</label>
        <input class="input" id="name" name="name" value="{{ old('name', $package->name) }}" required placeholder="e.g. Monthly Unlimited">
        @error('name')<span class="error">{{ $message }}</span>@enderror
      </div>
      <div class="field @error('price') has-error @enderror">
        <label class="label" for="price">Price</label>
        <div class="input-group"><span class="lead">{{ \App\Support\Money::symbol() }}</span>
          <input class="input" id="price" name="price" type="number" step="0.01" min="0" inputmode="decimal" value="{{ old('price', $package->exists ? number_format($package->price(), 2, '.', '') : '') }}" required placeholder="49.00">
        </div>
        @error('price')<span class="error">{{ $message }}</span>@enderror
      </div>
      <div class="field @error('duration_months') has-error @enderror">
        <label class="label" for="duration_months">Billing</label>
        @php $current = (int) old('duration_months', $package->duration_months ?: 1); @endphp
        <select class="select" id="duration_months" name="duration_months">
          @foreach ([1 => 'Monthly (renews every month)', 2 => '2 months, paid upfront', 3 => '3 months, paid upfront', 6 => '6 months, paid upfront', 9 => '9 months, paid upfront', 12 => '12 months, paid upfront', 18 => '18 months, paid upfront', 24 => '24 months, paid upfront'] as $m => $label)
            <option value="{{ $m }}" @selected($current === $m)>{{ $label }}</option>
          @endforeach
          @if (! in_array($current, [1, 2, 3, 6, 9, 12, 18, 24]))<option value="{{ $current }}" selected>{{ $current }} months</option>@endif
        </select>
        @error('duration_months')<span class="error">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>
  <div class="form-actions">
    <a href="{{ route('packages.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> Save package</button>
  </div>
</form>
@endsection
