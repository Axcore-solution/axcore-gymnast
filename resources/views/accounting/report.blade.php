@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Reports &amp; Balance Sheet</h1>
  <a href="{{ route('accounting.index') }}" class="btn btn-ghost">&larr; Back to Accounting</a>
</div>

<div class="stat-grid">
  <div class="stat-tile">
    <div class="lbl">Total Income (all time)</div>
    <div class="val">${{ number_format($totalIncome, 2) }}</div>
  </div>
  <div class="stat-tile">
    <div class="lbl">Total Expenses (all time)</div>
    <div class="val">${{ number_format($totalExpense, 2) }}</div>
  </div>
  <div class="stat-tile {{ $net < 0 ? 'danger' : '' }}">
    <div class="lbl">Net</div>
    <div class="val">{{ $net < 0 ? '-' : '' }}${{ number_format(abs($net), 2) }}</div>
  </div>
</div>

<div class="form-row">
  <div class="card">
    <h3 style="margin-top:0;">Expenses by Category</h3>
    <table>
      <thead><tr><th>Category</th><th>Count</th><th>Total</th></tr></thead>
      <tbody>
        @forelse ($expensesByCategory as $row)
          <tr>
            <td>{{ ucfirst($row->category) }}</td>
            <td>{{ $row->count }}</td>
            <td>${{ number_format($row->total_cents / 100, 2) }}</td>
          </tr>
        @empty
          <tr><td colspan="3">No expenses yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Monthly Income vs Expenses</h3>
    <table>
      <thead><tr><th>Month</th><th>Income</th><th>Expenses</th></tr></thead>
      <tbody>
        @php
          $months = $monthlyIncome->pluck('ym')->merge($monthlyExpenses->pluck('ym'))->unique()->sortDesc();
        @endphp
        @forelse ($months as $ym)
          <tr>
            <td>{{ $ym }}</td>
            <td>${{ number_format(($monthlyIncome->firstWhere('ym', $ym)->total_cents ?? 0) / 100, 2) }}</td>
            <td>${{ number_format(($monthlyExpenses->firstWhere('ym', $ym)->total_cents ?? 0) / 100, 2) }}</td>
          </tr>
        @empty
          <tr><td colspan="3">No data yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
