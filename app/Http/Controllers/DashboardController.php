<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\Member;
use App\Models\Package;
use Axcore\CoreSaas\Models\Expense;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(): View
    {
        $orgId = Tenant::id();
        $today = today();
        [$monthStart, $monthEnd] = [now()->startOfMonth(), now()->endOfMonth()];
        [$prevStart, $prevEnd] = [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()];

        $revenue = fn (Carbon $from, Carbon $to) => Transaction::where('organization_id', $orgId)->where('direction', 'credit')
            ->whereBetween('occurred_on', [$from->toDateString(), $to->toDateString()])->sum('amount_cents') / 100;
        $expenses = fn (Carbon $from, Carbon $to) => Expense::where('organization_id', $orgId)
            ->whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])->sum('amount_cents') / 100;
        $joins = fn (Carbon $from, Carbon $to) => Member::whereBetween('joined_on', [$from->toDateString(), $to->toDateString()])->count();
        $pct = fn (float $now, float $prev) => $prev > 0 ? (($now - $prev) / $prev) * 100 : ($now > 0 ? 100.0 : 0.0);

        $revThis = $revenue($monthStart, $monthEnd);
        $revLast = $revenue($prevStart, $prevEnd);
        $expThis = $expenses($monthStart, $monthEnd);
        $expLast = $expenses($prevStart, $prevEnd);

        $activeMembers = Member::where('status', 'active')->count();
        $totalMembers = Member::count();
        $newThisMonth = $joins($monthStart, $monthEnd);

        $overdue = Member::with('package')->where('status', 'active')->where('next_due_on', '<', $today->toDateString())->orderBy('next_due_on')->get();
        $expiring = Member::with('package')->where('status', 'active')
            ->whereBetween('package_ends_on', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()])
            ->orderBy('package_ends_on')->get();
        $atRisk = $overdue->sum(fn (Member $m) => ($m->package?->price_cents ?? 0) / 100);

        $instructors = Instructor::where('active', true)->get();
        $payroll = $instructors->sum(fn (Instructor $i) => ($i->pay_frequency === 'weekly' ? $i->pay_cents * 52 / 12 : $i->pay_cents) / 100);

        // Last 6 months, oldest first
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonthsNoOverflow($i));
        $since = $months->first()->toDateString();
        $revByMonth = Transaction::where('organization_id', $orgId)->where('direction', 'credit')->where('occurred_on', '>=', $since)
            ->selectRaw("DATE_FORMAT(occurred_on, '%Y-%m') ym, SUM(amount_cents) c")->groupBy('ym')->pluck('c', 'ym');
        $expByMonth = Expense::where('organization_id', $orgId)->where('spent_on', '>=', $since)
            ->selectRaw("DATE_FORMAT(spent_on, '%Y-%m') ym, SUM(amount_cents) c")->groupBy('ym')->pluck('c', 'ym');
        $joinsByMonth = Member::where('joined_on', '>=', $since)
            ->selectRaw("DATE_FORMAT(joined_on, '%Y-%m') ym, COUNT(*) c")->groupBy('ym')->pluck('c', 'ym');

        $chart = [
            'labels' => $months->map(fn ($m) => \App\Support\Fmt::month($m))->all(),
            'revenue' => $months->map(fn ($m) => ($revByMonth[$m->format('Y-m')] ?? 0) / 100)->all(),
            'expenses' => $months->map(fn ($m) => ($expByMonth[$m->format('Y-m')] ?? 0) / 100)->all(),
            'joins' => $months->map(fn ($m) => (int) ($joinsByMonth[$m->format('Y-m')] ?? 0))->all(),
        ];

        $byPackage = Package::withCount(['members as active_count' => fn ($q) => $q->where('status', 'active')])
            ->orderByDesc('active_count')->get();

        $recentPayments = Transaction::with('reference')->where('organization_id', $orgId)->where('direction', 'credit')
            ->orderByDesc('occurred_on')->orderByDesc('id')->limit(6)->get();
        $recentMembers = Member::with('package')->latest()->limit(6)->get();

        $hour = (int) now()->format('G');

        return view('dashboard', [
            'greeting' => $hour < 12 ? __('Good morning') : ($hour < 18 ? __('Good afternoon') : __('Good evening')),
            'firstName' => explode(' ', trim(auth()->user()->name))[0],
            'activeMembers' => $activeMembers,
            'totalMembers' => $totalMembers,
            'newThisMonth' => $newThisMonth,
            'revThis' => $revThis,
            'revDelta' => $pct($revThis, $revLast),
            'expThis' => $expThis,
            'netThis' => $revThis - $expThis,
            'netLast' => $revLast - $expLast,
            'overdue' => $overdue,
            'expiring' => $expiring,
            'atRisk' => $atRisk,
            'instructorCount' => $instructors->count(),
            'payroll' => $payroll,
            'chart' => $chart,
            'byPackage' => $byPackage,
            'paidUp' => max(0, $activeMembers - $overdue->count() - $expiring->count()),
            'recentPayments' => $recentPayments,
            'recentMembers' => $recentMembers,
            'packageCount' => $byPackage->count(),
            'hasLogo' => (bool) Tenant::current()?->logoUrl(),
        ]);
    }
}
