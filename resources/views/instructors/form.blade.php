@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>{{ $instructor->exists ? 'Edit Instructor' : 'Add Instructor' }}</h1>
</div>
<div class="card" style="max-width:480px;">
  <form method="POST" action="{{ $instructor->exists ? route('instructors.update', $instructor) : route('instructors.store') }}">
    @csrf
    @if ($instructor->exists) @method('PUT') @endif

    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $instructor->name) }}" required>
    @error('name')<div class="err">{{ $message }}</div>@enderror

    <div class="form-row">
      <div>
        <label for="email">Email (optional)</label>
        <input id="email" name="email" type="email" value="{{ old('email', $instructor->email) }}">
        @error('email')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div>
        <label for="phone">Phone (optional)</label>
        <input id="phone" name="phone" value="{{ old('phone', $instructor->phone) }}">
      </div>
    </div>

    <div class="form-row">
      <div>
        <label for="pay">Pay (USD)</label>
        <input id="pay" name="pay" type="number" step="0.01" min="0" value="{{ old('pay', $instructor->exists ? $instructor->pay() : '') }}" required>
        @error('pay')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div>
        <label for="pay_frequency">Pay frequency</label>
        <select id="pay_frequency" name="pay_frequency">
          <option value="monthly" {{ old('pay_frequency', $instructor->pay_frequency) === 'monthly' ? 'selected' : '' }}>Monthly</option>
          <option value="weekly" {{ old('pay_frequency', $instructor->pay_frequency) === 'weekly' ? 'selected' : '' }}>Weekly</option>
        </select>
      </div>
    </div>

    <label for="hired_on">Hired on</label>
    <input id="hired_on" name="hired_on" type="date" value="{{ old('hired_on', optional($instructor->hired_on)->toDateString()) }}" required>
    @error('hired_on')<div class="err">{{ $message }}</div>@enderror

    <button type="submit" class="btn btn-primary" style="margin-top:18px;">Save Instructor</button>
  </form>
</div>
@endsection
