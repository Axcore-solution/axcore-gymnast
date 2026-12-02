<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Support\Money;
use Axcore\CoreSaas\Models\Expense;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(): View
    {
        $instructors = Instructor::orderByDesc('active')->orderBy('name')->get();
        $paidThisMonth = Expense::where('organization_id', Tenant::id())->where('category', 'salaries')
            ->whereBetween('spent_on', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->pluck('description')->all();

        return view('instructors.index', [
            'instructors' => $instructors,
            'payroll' => $instructors->where('active', true)->sum(fn (Instructor $i) => self::monthly($i)),
            'paidThisMonth' => $paidThisMonth,
        ]);
    }

    public static function monthly(Instructor $i): float
    {
        return ($i->pay_frequency === 'weekly' ? $i->pay_cents * 52 / 12 : $i->pay_cents) / 100;
    }

    public function create(): View
    {
        return view('instructors.form', ['instructor' => new Instructor(['pay_frequency' => 'monthly', 'hired_on' => today()])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $instructor = Instructor::create($this->validated($request) + ['active' => true]);

        return redirect()->route('instructors.index')->with('status', __(':name added to your team', ['name' => $instructor->name]));
    }

    public function edit(Instructor $instructor): View
    {
        return view('instructors.form', compact('instructor'));
    }

    public function update(Request $request, Instructor $instructor): RedirectResponse
    {
        $instructor->update($this->validated($request));

        return redirect()->route('instructors.index')->with('status', __('Instructor updated'));
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        $instructor->update(['active' => ! $instructor->active]);

        return redirect()->route('instructors.index')->with('status', $instructor->active ? __('Instructor reactivated') : __('Instructor marked inactive'));
    }

    /** Records this instructor's pay as a salary expense, so payroll shows up in the accounts. */
    public function recordPay(Instructor $instructor): RedirectResponse
    {
        Expense::create([
            'organization_id' => Tenant::id(),
            'category' => 'salaries',
            'description' => 'Pay: '.$instructor->name,
            'amount_cents' => $instructor->pay_cents,
            'currency' => Tenant::current()?->currency ?: 'USD',
            'spent_on' => now()->toDateString(),
        ]);

        return redirect()->route('instructors.index')
            ->with('status', __('Pay recorded for :name', ['name' => $instructor->name]))
            ->with('status_detail', __(":amount added to this month's salary expenses.", ['amount' => Money::format($instructor->pay())]));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'pay' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'pay_frequency' => ['required', 'in:monthly,weekly'],
            'hired_on' => ['required', 'date'],
        ]);

        return [
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'pay_cents' => (int) round($data['pay'] * 100),
            'pay_frequency' => $data['pay_frequency'],
            'hired_on' => $data['hired_on'],
        ];
    }
}
