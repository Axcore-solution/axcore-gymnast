@extends('layouts.app')
@section('title', $package->exists ? __('Edit package') : __('New package'))
@section('content')
<a href="{{ route('packages.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ __('Packages') }}</a>
<div class="page-head" data-animate>
  <div><h1>{{ $package->exists ? __('Edit :name', ['name' => $package->name]) : __('New package') }}</h1><p>{{ __('Price changes apply to new enrollments and renewals from now on.') }}</p></div>
</div>

<form method="POST" action="{{ $package->exists ? route('packages.update', $package) : route('packages.store') }}" class="card form-card" data-animate style="--i:1" novalidate>
  @csrf
  @if ($package->exists) @method('PUT') @endif
  <div class="form-section">
    <div class="fields">
      <div class="field full @error('name') has-error @enderror">
        <label class="label" for="name">{{ __('Package name') }}</label>
        <input class="input" id="name" name="name" value="{{ old('name', $package->name) }}" required placeholder="{{ __('e.g. Monthly Unlimited') }}">
        @error('name')<span class="error">{{ $message }}</span>@enderror
      </div>
      <div class="field @error('price') has-error @enderror">
        <label class="label" for="price">{{ __('Price') }}</label>
        <div class="input-group"><span class="lead">{{ \App\Support\Money::symbol() }}</span>
          <input class="input" id="price" name="price" type="number" step="0.01" min="0" inputmode="decimal" value="{{ old('price', $package->exists ? number_format($package->price(), 2, '.', '') : '') }}" required placeholder="49.00">
        </div>
        @error('price')<span class="error">{{ $message }}</span>@enderror
      </div>
      <div class="field @error('duration_months') has-error @enderror">
        <label class="label" for="duration_months">{{ __('Billing') }}</label>
        @php $current = (int) old('duration_months', $package->duration_months ?: 1); @endphp
        <select class="select" id="duration_months" name="duration_months">
          @foreach ([1 => __('Monthly (renews every month)'), 2 => __(':count months, paid upfront', ['count' => 2]), 3 => __(':count months, paid upfront', ['count' => 3]), 6 => __(':count months, paid upfront', ['count' => 6]), 9 => __(':count months, paid upfront', ['count' => 9]), 12 => __(':count months, paid upfront', ['count' => 12]), 18 => __(':count months, paid upfront', ['count' => 18]), 24 => __(':count months, paid upfront', ['count' => 24])] as $m => $label)
            <option value="{{ $m }}" @selected($current === $m)>{{ $label }}</option>
          @endforeach
          @if (! in_array($current, [1, 2, 3, 6, 9, 12, 18, 24]))<option value="{{ $current }}" selected>{{ __(':count months', ['count' => $current]) }}</option>@endif
        </select>
        @error('duration_months')<span class="error">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>
  <div class="form-actions">
    <a href="{{ route('packages.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    <button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> {{ __('Save package') }}</button>
  </div>
</form>
@endsection
