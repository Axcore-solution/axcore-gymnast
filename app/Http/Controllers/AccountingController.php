<?php

namespace App\Http\Controllers;

use Axcore\CoreSaas\Models\Expense;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function index(): View
    {
        $orgId = Tenant::id();

        $transactions = Transaction::where('organization_id', $orgId)->latest('occurred_on')->limit(25)->get();
        $expenses = Expense::where('organization_id', $orgId)->latest('spent_on')->limit(25)->get();

        return view('accounting.index', compact('transactions', 'expenses'));
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'spent_on' => ['required', 'date'],
        ]);

        Expense::create([
            'organization_id' => Tenant::id(),
            'category' => $data['category'],
            'description' => $data['description'] ?? null,
            'amount_cents' => (int) round($data['amount'] * 100),
            'currency' => 'USD',
            'spent_on' => $data['spent_on'],
        ]);

        return redirect()->route('accounting.index')->with('status', 'Expense recorded.');
    }

    public function report(): View
    {
        $orgId = Tenant::id();

        $totalIncomeCents = Transaction::where('organization_id', $orgId)->where('direction', 'credit')->sum('amount_cents');
        $totalExpenseCents = Expense::where('organization_id', $orgId)->sum('amount_cents');

        $expensesByCategory = Expense::where('organization_id', $orgId)
            ->selectRaw('category, SUM(amount_cents) as total_cents, COUNT(*) as count')
            ->groupBy('category')
            ->orderByDesc('total_cents')
            ->get();

        $monthlyIncome = Transaction::where('organization_id', $orgId)
            ->where('direction', 'credit')
            ->selectRaw("DATE_FORMAT(occurred_on, '%Y-%m') as ym, SUM(amount_cents) as total_cents")
            ->groupBy('ym')->orderByDesc('ym')->limit(12)->get();

        $monthlyExpenses = Expense::where('organization_id', $orgId)
            ->selectRaw("DATE_FORMAT(spent_on, '%Y-%m') as ym, SUM(amount_cents) as total_cents")
            ->groupBy('ym')->orderByDesc('ym')->limit(12)->get();

        return view('accounting.report', [
            'totalIncome' => $totalIncomeCents / 100,
            'totalExpense' => $totalExpenseCents / 100,
            'net' => ($totalIncomeCents - $totalExpenseCents) / 100,
            'expensesByCategory' => $expensesByCategory,
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpenses' => $monthlyExpenses,
        ]);
    }
}
