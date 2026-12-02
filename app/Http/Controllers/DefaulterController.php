<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\View\View;

class DefaulterController extends Controller
{
    public function index(): View
    {
        $overdue = Member::with('package')
            ->where('status', 'active')
            ->where('next_due_on', '<', now()->toDateString())
            ->orderBy('next_due_on')
            ->get();

        $expiringSoon = Member::with('package')
            ->where('status', 'active')
            ->whereBetween('package_ends_on', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->orderBy('package_ends_on')
            ->get();

        return view('defaulters.index', compact('overdue', 'expiringSoon'));
    }
}
