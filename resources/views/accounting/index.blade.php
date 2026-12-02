@extends('layouts.app')
@section('content')
<div class="page-head">
  <h1>Accounting</h1>
  <a href="{{ route('accounting.report') }}" class="btn btn-ghost">View Reports &amp; Balance Sheet</a>
</div>

<div class="form-row" style="margin-bottom:20px;">
  <div class="card">
    <h3 style="margin-top:0;">Recent Transactions</h3>
    <table>
      <thead><tr><th>Date</th><th>Description</th><th></th><th>Amount</th></tr></thead>
      <tbody>
        @forelse ($transactions as $transaction)
          <tr>
            <td>{{ $transaction->occurred_on->format('M j, Y') }}</td>
            <td>{{ $transaction->description }}</td>
            <td><span class="badge badge-{{ $transaction->direction === 'credit' ? 'ok' : 'danger' }}">{{ ucfirst($transaction->direction) }}</span></td>
            <td>${{ number_format($transaction->amount(), 2) }}</td>
          </tr>
        @empty
          <tr><td colspan="4">No transactions yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card">
    <h3 style="margin-top:0;">Record an Expense</h3>
    <form method="POST" action="{{ route('accounting.expenses.store') }}">
      @csrf
      <label for="category">Category</label>
      <select id="category" name="category">
        <option value="salaries">Salaries</option>
        <option value="rent">Rent</option>
        <option value="utilities">Utilities</option>
        <option value="equipment">Equipment</option>
        <option value="maintenance">Maintenance</option>
        <option value="other">Other</option>
      </select>

      <label for="description">Description (optional)</label>
      <input id="description" name="description" value="{{ old('description') }}">

      <label for="amount">Amount (USD)</label>
      <input id="amount" name="amount" type="number" step="0.01" min="0" value="{{ old('amount') }}" required>
      @error('amount')<div class="err">{{ $message }}</div>@enderror

      <label for="spent_on">Date</label>
      <input id="spent_on" name="spent_on" type="date" value="{{ old('spent_on', now()->toDateString()) }}" required>

      <button type="submit" class="btn btn-primary" style="margin-top:14px;">Record Expense</button>
    </form>
  </div>
</div>

<div class="card">
  <h3 style="margin-top:0;">Recent Expenses</h3>
  <table>
    <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th></tr></thead>
    <tbody>
      @forelse ($expenses as $expense)
        <tr>
          <td>{{ $expense->spent_on->format('M j, Y') }}</td>
          <td>{{ ucfirst($expense->category) }}</td>
          <td>{{ $expense->description ?: '-' }}</td>
          <td>${{ number_format($expense->amount(), 2) }}</td>
        </tr>
      @empty
        <tr><td colspan="4">No expenses recorded yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
