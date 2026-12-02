@extends('layouts.app')
@section('title', $instructor->exists ? __('Edit instructor') : __('Add instructor'))
@section('content')
<a href="{{ route('instructors.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ __('Instructors') }}</a>
<div class="page-head" data-animate>
  <div><h1>{{ $instructor->exists ? __('Edit :name', ['name' => $instructor->name]) : __('Add an instructor') }}</h1><p>{{ __('Pay is used when you record payroll as an expense.') }}</p></div>
</div>

<form method="POST" action="{{ $instructor->exists ? route('instructors.update', $instructor) : route('instructors.store') }}" class="card form-card" data-animate style="--i:1" novalidate>
  @csrf
  @if ($instructor->exists) @method('PUT') @endif
  <div class="form-section">
    <h3>{{ __('Details') }}</h3>
    <p>{{ __('Contact details are optional.') }}</p>
    <div class="fields">
      <div class="field full @error('name') has-error @enderror">
        <label class="label" for="name">{{ __('Full name') }}</label>
        <input class="input" id="name" name="name" value="{{ old('name', $instructor->name) }}" required>
        @error('name')<span class="error">{{ $message }}</span>@enderror
      </div>
      <div class="field @error('email') has-error @enderror">
        <label class="label" for="email">{{ __('Email') }} <span class="opt">{{ __('(optional)') }}</span></label>
        <input class="input" id="email" type="email" name="email" value="{{ old('email', $instructor->email) }}">
        @error('email')<span class="error">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="label" for="phone">{{ __('Phone') }} <span class="opt">{{ __('(optional)') }}</span></label>
        <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone', $instructor->phone) }}">
      </div>
    </div>
  </div>
  <div class="form-section">
    <h3>{{ __('Pay') }}</h3>
    <p>{{ __('What you pay this instructor and how often.') }}</p>
    <div class="fields">
      <div class="field @error('pay') has-error @enderror">
        <label class="label" for="pay">{{ __('Amount') }}</label>
        <div class="input-group"><span class="lead">{{ \App\Support\Money::symbol() }}</span>
          <input class="input" id="pay" name="pay" type="number" step="0.01" min="0" inputmode="decimal" value="{{ old('pay', $instructor->exists ? number_format($instructor->pay(), 2, '.', '') : '') }}" required>
        </div>
        @error('pay')<span class="error">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label class="label" for="pay_frequency">{{ __('Paid') }}</label>
        <select class="select" id="pay_frequency" name="pay_frequency">
          <option value="monthly" @selected(old('pay_frequency', $instructor->pay_frequency) === 'monthly')>Monthly</option>
          <option value="weekly" @selected(old('pay_frequency', $instructor->pay_frequency) === 'weekly')>Weekly</option>
        </select>
      </div>
      <div class="field @error('hired_on') has-error @enderror">
        <label class="label" for="hired_on">{{ __('Start date') }}</label>
        <input class="input" id="hired_on" type="date" name="hired_on" value="{{ old('hired_on', optional($instructor->hired_on)->toDateString()) }}" required>
        @error('hired_on')<span class="error">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>
  <div class="form-actions">
    <a href="{{ route('instructors.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    <button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> {{ __('Save instructor') }}</button>
  </div>
</form>
@endsection
