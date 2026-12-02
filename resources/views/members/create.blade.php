@extends('layouts.app')
@section('title', __('Enroll a member'))
@section('content')
@php $sym = \App\Support\Money::symbol(); @endphp
<a href="{{ route('members.index') }}" class="back-link"><x-icon name="arrow-left" :size="15" /> {{ __('Members') }}</a>
<div class="page-head" data-animate>
  <div><h1>{{ __('Enroll a member') }}</h1><p>{{ __('Takes about a minute. The waiver, membership card and invoice are created for you.') }}</p></div>
</div>

@if ($packages->isEmpty())
  <div class="card" data-animate>
    <x-empty-state icon="package" :title="__('Create a package first')" :text="__('Members are enrolled on one of your membership packages, for example Monthly, 3 months or 12 months.')">
      <a href="{{ route('packages.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> {{ __('Create a package') }}</a>
    </x-empty-state>
  </div>
@else
<div class="grid grid-main">
  <form method="POST" action="{{ route('members.store') }}" class="card" data-animate style="--i:1" novalidate>
    @csrf
    <div class="form-section">
      <h3>{{ __('Member details') }}</h3>
      <p>{{ __('Email is optional, but lets us send them a copy of their waiver.') }}</p>
      <div class="fields">
        <div class="field full @error('name') has-error @enderror">
          <label class="label" for="name">{{ __('Full name') }}</label>
          <input class="input" id="name" name="name" value="{{ old('name') }}" required autocomplete="off" placeholder="{{ __('e.g. Sara Rossi') }}">
          @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field @error('email') has-error @enderror">
          <label class="label" for="email">{{ __('Email') }} <span class="opt">{{ __('(optional)') }}</span></label>
          <div class="input-group"><span class="lead"><x-icon name="mail" :size="16" /></span><input class="input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="name@email.com"></div>
          @error('email')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
          <label class="label" for="phone">{{ __('Phone') }} <span class="opt">{{ __('(optional)') }}</span></label>
          <div class="input-group"><span class="lead"><x-icon name="phone" :size="16" /></span><input class="input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+39 ..."></div>
        </div>
      </div>
    </div>

    <div class="form-section">
      <h3>{{ __('Membership') }}</h3>
      <p>{{ __('Pick the package they\'re paying for today.') }}</p>
      <div class="choice-grid @error('package_id') has-error @enderror" role="radiogroup" aria-label="{{ __('Package') }}">
        @foreach ($packages as $i => $p)
          <label class="choice">
            <input type="radio" name="package_id" value="{{ $p->id }}" {{ (string) old('package_id', $packages->count() === 1 ? $p->id : '') === (string) $p->id ? 'checked' : '' }} required>
            <span class="box">
              <b>{{ $p->name }}</b>
              <span class="price">{{ \App\Support\Money::format($p->price()) }}</span>
              <small>{{ $p->duration_months == 1 ? __('Renews every month') : __(':count months, paid upfront', ['count' => $p->duration_months]) }}</small>
            </span>
          </label>
        @endforeach
      </div>
      @error('package_id')<span class="error mt-2">{{ __('Please choose a package.') }}</span>@enderror
      <div class="fields mt-4">
        <div class="field @error('joined_on') has-error @enderror">
          <label class="label" for="joined_on">{{ __('Start date') }}</label>
          <input class="input" id="joined_on" type="date" name="joined_on" value="{{ old('joined_on', now()->toDateString()) }}" required>
          @error('joined_on')<span class="error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>

    <div class="form-section">
      <h3>{{ __('Liability waiver') }}</h3>
      <p>{{ __('Ask the member to sign below with a finger or mouse, or leave it empty to print the waiver and sign on paper.') }}</p>
      <div class="sig-pad" data-signature-pad="#signature_data_url">
        <canvas aria-label="{{ __('Signature area') }}"></canvas>
        <span class="hint" data-text="{{ __('Sign above this line') }}">{{ __('Sign above this line') }}</span>
        <button type="button" class="btn btn-secondary btn-sm sig-clear" data-clear><x-icon name="refresh" :size="15" /> {{ __('Clear') }}</button>
      </div>
      <input type="hidden" name="signature_data_url" id="signature_data_url">
    </div>

    <div class="form-actions">
      <a href="{{ route('members.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
      <button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> {{ __('Enroll member') }}</button>
    </div>
  </form>

  <aside class="stack" data-animate style="--i:2">
    <div class="card card-pad">
      <h3 style="font-size:15px">{{ __('What happens next') }}</h3>
      <div class="list" style="margin:12px -22px -10px">
        <div class="list-item"><span class="icon-chip"><x-icon name="pen" :size="17" /></span><div class="grow"><b>{{ __('Waiver saved') }}</b><small>{{ __('PDF with their signature, emailed if you add an email') }}</small></div></div>
        <div class="list-item"><span class="icon-chip teal"><x-icon name="id-card" :size="17" /></span><div class="grow"><b>{{ __('Membership card') }}</b><small>{{ __('Your logo and a QR code, ready to print') }}</small></div></div>
        <div class="list-item"><span class="icon-chip green"><x-icon name="receipt" :size="17" /></span><div class="grow"><b>{{ __('Invoice and payment') }}</b><small>{{ __('Recorded in your accounts automatically') }}</small></div></div>
        <div class="list-item"><span class="icon-chip amber"><x-icon name="calendar" :size="17" /></span><div class="grow"><b>{{ __('Next due date') }}</b><small>{{ __('Tracked, so late payers show up in Defaulters') }}</small></div></div>
      </div>
    </div>
  </aside>
</div>
@endif
@endsection
