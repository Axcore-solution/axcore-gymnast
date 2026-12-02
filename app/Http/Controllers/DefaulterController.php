<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\View\View;

class DefaulterController extends Controller
{
    public function index(): View
    {
        $today = today()->toDateString();

        $overdue = Member::with('package')->where('status', 'active')->where('next_due_on', '<', $today)->orderBy('next_due_on')->get();
        $expiring = Member::with('package')->where('status', 'active')
            ->whereBetween('package_ends_on', [$today, today()->addDays(7)->toDateString()])->orderBy('package_ends_on')->get();

        return view('defaulters.index', [
            'overdue' => $overdue,
            'expiring' => $expiring,
            'owed' => $overdue->sum(fn (Member $m) => ($m->package?->price_cents ?? 0) / 100),
            'oldest' => $overdue->max(fn (Member $m) => $m->daysOverdue()) ?? 0,
        ]);
    }
}
