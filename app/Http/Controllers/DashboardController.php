<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\Member;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function show()
    {
        $orgId = Tenant::id();

        $totalMembers = Member::count();
        $totalInstructors = Instructor::count();

        $revenueThisMonth = DB::table('transactions')
            ->where('organization_id', $orgId)
            ->where('direction', 'credit')
            ->whereBetween('occurred_on', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount_cents') / 100;

        $defaultersCount = Member::query()
            ->where('status', 'active')
            ->where('next_due_on', '<', now()->toDateString())
            ->count();

        $expiringSoonCount = Member::query()
            ->where('status', 'active')
            ->whereBetween('package_ends_on', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->count();

        $recentMembers = Member::with('package')->latest()->limit(8)->get();

        return view('dashboard', compact(
            'totalMembers', 'totalInstructors', 'revenueThisMonth',
            'defaultersCount', 'expiringSoonCount', 'recentMembers'
        ));
    }
}
