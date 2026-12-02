@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Gym Profile</h1>
</div>
<div class="card" style="max-width:480px;">
  <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @if ($organization->logo_path)
      <img src="{{ $organization->logo_path }}" style="height:48px; margin-bottom:10px;" alt="Current logo">
    @endif
    <label for="logo">Logo (used on membership cards &amp; invoices)</label>
    <input id="logo" name="logo" type="file" accept="image/*">
    @error('logo')<div class="err">{{ $message }}</div>@enderror

    <label for="name">Gym name</label>
    <input id="name" name="name" value="{{ old('name', $organization->name) }}" required>
    @error('name')<div class="err">{{ $message }}</div>@enderror

    <label for="billing_email">Billing email</label>
    <input id="billing_email" name="billing_email" type="email" value="{{ old('billing_email', $organization->billing_email) }}">

    <label for="address">Address</label>
    <input id="address" name="address" value="{{ old('address', $organization->address) }}">

    <label for="phone">Phone</label>
    <input id="phone" name="phone" value="{{ old('phone', $organization->phone) }}">

    <button type="submit" class="btn btn-primary" style="margin-top:18px;">Save</button>
  </form>
</div>
@endsection
