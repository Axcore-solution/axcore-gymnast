<?php

namespace App\Http\Controllers;

use Axcore\CoreSaas\Models\Expense;
use App\Models\Instructor;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(): View
    {
        $instructors = Instructor::orderBy('name')->get();

        return view('instructors.index', compact('instructors'));
    }

    public function create(): View
    {
        return view('instructors.form', ['instructor' => new Instructor()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Instructor::create($this->validated($request) + ['active' => true]);

        return redirect()->route('instructors.index')->with('status', 'Instructor added.');
    }

    public function edit(Instructor $instructor): View
    {
        return view('instructors.form', compact('instructor'));
    }

    public function update(Request $request, Instructor $instructor): RedirectResponse
    {
        $instructor->update($this->validated($request));

        return redirect()->route('instructors.index')->with('status', 'Instructor updated.');
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        $instructor->update(['active' => false]);

        return redirect()->route('instructors.index')->with('status', 'Instructor marked inactive.');
    }

    /**
     * Records this instructor's pay as a one-off expense (e.g. this month's salary run),
     * so it shows up in the accounting expense report without re-typing the amount.
     */
    public function recordPay(Instructor $instructor): RedirectResponse
    {
        Expense::create([
            'organization_id' => Tenant::id(),
            'category' => 'salaries',
            'description' => 'Pay: '.$instructor->name,
            'amount_cents' => $instructor->pay_cents,
            'currency' => 'USD',
            'spent_on' => now()->toDateString(),
        ]);

        return redirect()->route('instructors.index')->with('status', "Recorded {$instructor->name}'s pay as an expense.");
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'pay' => ['required', 'numeric', 'min:0'],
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
