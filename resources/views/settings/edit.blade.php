@extends('layouts.app')
@section('title', __('Gym profile'))
@push('head')<style>@include('core-saas::cards.styles')</style>@endpush
@section('content')
@php $current = $organization->brandColor(); @endphp
<div class="page-head" data-animate>
  <div><h1>{{ __('Gym profile') }}</h1><p>{{ __('Your logo, colour and details appear on membership cards, invoices, waivers and reports.') }}</p></div>
</div>

<div class="grid grid-main">
  <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="card" data-animate style="--i:1" novalidate>
    @csrf @method('PUT')
    <div class="form-section">
      <h3>{{ __('Branding') }}</h3>
      <p>{{ __('PNG with a transparent background works best. We resize it automatically.') }}</p>
      <label class="dropzone" data-dropzone>
        <span class="preview">
          @if ($organization->logoUrl())
            <img src="{{ $organization->logoUrl() }}" alt="{{ __('Current logo') }}">
          @else
            <img hidden alt="">
            <span class="ph" style="color:var(--ink-300)"><x-icon name="image" :size="30" :stroke="1.6" /></span>
          @endif
        </span>
        <span style="display:flex;flex-direction:column;gap:4px">
          <b style="font-size:14px">{!! __('Drop your logo here, or :browse', ['browse' => '<span style="color:var(--indigo-600)">'.e(__('browse')).'</span>']) !!}</b>
          <span class="help" data-file-name>{{ __('PNG, JPG or WebP, up to 4 MB') }}</span>
          <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="sr-only">
        </span>
      </label>
      @error('logo')<span class="error mt-2">{{ $message }}</span>@enderror
      @if ($organization->logoUrl())
        <label class="check mt-3"><input type="checkbox" name="remove_logo" value="1"> {{ __('Remove current logo') }}</label>
      @endif

      <div class="field mt-4">
        <span class="label">{{ __('Card colour') }}</span>
        <div class="swatches" data-color-sync>
          @foreach ($swatches as $hex)
            <label class="swatch" style="background:{{ $hex }}" title="{{ $hex }}"><input type="radio" name="_swatch" value="{{ $hex }}" @checked(strtolower($current) === $hex)><span class="sr-only">{{ $hex }}</span></label>
          @endforeach
          <input type="color" class="color-input" value="{{ $current }}" aria-label="{{ __('Custom colour') }}">
          <input type="hidden" name="brand_color" value="{{ $current }}">
        </div>
        <span class="help">{{ __('Used on membership cards and as the accent on invoices and reports.') }}</span>
      </div>
    </div>

    <div class="form-section">
      <h3>{{ __('Gym details') }}</h3>
      <p>{{ __('Shown on cards (for returning lost cards), invoices and emails.') }}</p>
      <div class="fields">
        <div class="field full @error('name') has-error @enderror">
          <label class="label" for="name">{{ __('Gym name') }}</label>
          <input class="input" id="name" name="name" value="{{ old('name', $organization->name) }}" required>
          @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field @error('billing_email') has-error @enderror">
          <label class="label" for="billing_email">{{ __('Email') }}</label>
          <input class="input" id="billing_email" type="email" name="billing_email" value="{{ old('billing_email', $organization->billing_email) }}">
          @error('billing_email')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
          <label class="label" for="phone">{{ __('Phone') }}</label>
          <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone', $organization->phone) }}">
        </div>
        <div class="field full">
          <label class="label" for="address">{{ __('Address') }}</label>
          <input class="input" id="address" name="address" value="{{ old('address', $organization->address) }}" placeholder="{{ __('Street, city') }}">
        </div>
      </div>
    </div>
    <div class="form-section">
      <h3>{{ __('Language and currency') }}</h3>
      <p>{{ __('Used across the app, exports, invoices and emails. Amounts already recorded keep their value; only the display changes.') }}</p>
      <div class="fields">
        <div class="field @error('locale') has-error @enderror">
          <label class="label" for="locale">{{ __('Language') }}</label>
          <select class="select" id="locale" name="locale">
            @foreach (\Axcore\CoreSaas\Support\Locales::ALL as $code => $row)
              <option value="{{ $code }}" @selected(old('locale', $organization->locale ?: app()->getLocale()) === $code)>{{ $row[0] }}</option>
            @endforeach
          </select>
          @error('locale')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field @error('currency') has-error @enderror">
          <label class="label" for="currency">{{ __('Currency') }}</label>
          <select class="select" id="currency" name="currency">
            @foreach (\Axcore\CoreSaas\Support\Currencies::codes() as $code)
              <option value="{{ $code }}" @selected(strtoupper(old('currency', $organization->currency ?: 'USD')) === $code)>{{ \Axcore\CoreSaas\Support\Currencies::label($code) }}</option>
            @endforeach
          </select>
          @error('currency')<span class="error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><x-icon name="check" :size="17" /> {{ __('Save profile') }}</button>
    </div>
  </form>

  <aside class="stack" data-animate style="--i:2">
    <section class="card">
      <div class="card-head"><div><h3>{{ __('Card preview') }}</h3><p>{{ __('Updates when you save') }}</p></div></div>
      <div style="padding:22px 18px 10px">
        <div class="card-frame thumb" style="margin:0 auto">@include('core-saas::cards.front')</div>
        <div class="card-caption">{{ __('Front') }}</div>
      </div>
      <div style="padding:6px 18px 24px">
        <div class="card-frame thumb" style="margin:0 auto">@include('core-saas::cards.back')</div>
        <div class="card-caption">{{ __('Back') }}</div>
      </div>
    </section>
  </aside>
</div>
@endsection
