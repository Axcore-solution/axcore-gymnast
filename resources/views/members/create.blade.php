@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Enroll a Member</h1>
</div>
<div class="card" style="max-width:560px;">
  <form method="POST" action="{{ route('members.store') }}" id="enroll-form">
    @csrf

    <label for="name">Full name</label>
    <input id="name" name="name" value="{{ old('name') }}" required>
    @error('name')<div class="err">{{ $message }}</div>@enderror

    <div class="form-row">
      <div>
        <label for="email">Email (optional, for waiver copy)</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}">
        @error('email')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div>
        <label for="phone">Phone (optional)</label>
        <input id="phone" name="phone" value="{{ old('phone') }}">
      </div>
    </div>

    <label for="package_id">Package</label>
    <select id="package_id" name="package_id" required>
      <option value="">Select a package&hellip;</option>
      @foreach ($packages as $package)
        <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
          {{ $package->name }} &mdash; ${{ number_format($package->price(), 2) }}
          ({{ $package->duration_months == 1 ? 'monthly' : $package->duration_months.' months' }})
        </option>
      @endforeach
    </select>
    @error('package_id')<div class="err">{{ $message }}</div>@enderror
    @if ($packages->isEmpty())
      <div class="err">You have no active packages yet. <a href="{{ route('packages.create') }}" style="text-decoration:underline;">Create one first</a>.</div>
    @endif

    <label for="joined_on">Join date</label>
    <input id="joined_on" name="joined_on" type="date" value="{{ old('joined_on', now()->toDateString()) }}" required>
    @error('joined_on')<div class="err">{{ $message }}</div>@enderror

    <label>Liability waiver signature (optional &mdash; leave blank to print &amp; sign on paper instead)</label>
    <canvas id="signature-pad" width="500" height="150" style="border:1px solid var(--border-strong); border-radius:10px; width:100%; max-width:500px; touch-action:none; background:#fff;"></canvas>
    <div style="margin-top:6px;">
      <button type="button" id="clear-signature" class="btn btn-ghost" style="padding:6px 12px;">Clear</button>
    </div>
    <input type="hidden" name="signature_data_url" id="signature_data_url">

    <button type="submit" class="btn btn-primary" style="margin-top:18px;" {{ $packages->isEmpty() ? 'disabled' : '' }}>Enroll Member</button>
  </form>
</div>

<script>
(function () {
  var canvas = document.getElementById('signature-pad');
  var ctx = canvas.getContext('2d');
  var drawing = false;
  var hasDrawn = false;

  function pos(e) {
    var rect = canvas.getBoundingClientRect();
    var scaleX = canvas.width / rect.width;
    var scaleY = canvas.height / rect.height;
    var point = e.touches ? e.touches[0] : e;
    return { x: (point.clientX - rect.left) * scaleX, y: (point.clientY - rect.top) * scaleY };
  }

  function start(e) {
    drawing = true; hasDrawn = true;
    var p = pos(e);
    ctx.beginPath();
    ctx.moveTo(p.x, p.y);
    e.preventDefault();
  }
  function move(e) {
    if (!drawing) return;
    var p = pos(e);
    ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.strokeStyle = '#10131f';
    ctx.lineTo(p.x, p.y);
    ctx.stroke();
    e.preventDefault();
  }
  function end() { drawing = false; }

  canvas.addEventListener('mousedown', start);
  canvas.addEventListener('mousemove', move);
  window.addEventListener('mouseup', end);
  canvas.addEventListener('touchstart', start);
  canvas.addEventListener('touchmove', move);
  canvas.addEventListener('touchend', end);

  document.getElementById('clear-signature').addEventListener('click', function () {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    hasDrawn = false;
  });

  document.getElementById('enroll-form').addEventListener('submit', function () {
    if (hasDrawn) {
      document.getElementById('signature_data_url').value = canvas.toDataURL('image/png');
    }
  });
})();
</script>
@endsection
