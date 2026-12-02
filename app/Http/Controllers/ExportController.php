<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\Member;
use App\Models\Package;
use App\Support\Money;
use App\Support\Period;
use Axcore\CoreSaas\Export\Report;
use Axcore\CoreSaas\Models\Expense;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Every list in Gymnast can be exported three ways from the same definition:
 * CSV (spreadsheets), branded PDF, or a print-ready page.
 */
class ExportController extends Controller
{
    public const DATASETS = ['members', 'defaulters', 'instructors', 'packages', 'ledger', 'expenses', 'summary', 'statement'];

    public function __invoke(Request $request, string $dataset): Response
    {
        $format = in_array($request->query('format'), ['csv', 'pdf', 'print'], true) ? (string) $request->query('format') : 'pdf';
        [$title, $sections, $meta, $orientation, $basename] = $this->{$dataset}($request);

        return (new Report(Tenant::current(), $title, $sections, $meta, $orientation))->respond($format, $basename);
    }

    private static function money(float $value): array
    {
        return ['display' => Money::format($value), 'raw' => number_format($value, 2, '.', '')];
    }

    private function members(Request $request): array
    {
        $tab = array_key_exists((string) $request->query('tab'), MemberController::TABS) ? (string) $request->query('tab') : 'all';
        $members = MemberController::filtered($tab, trim((string) $request->query('q')))->with('package')->orderBy('member_no')->get();
        $label = ['active' => 'Active', 'overdue' => 'Overdue', 'expiring' => 'Expiring soon', 'cancelled' => 'Cancelled'];

        $rows = $members->map(fn (Member $m) => [
            'code' => $m->code(),
            'name' => $m->name,
            'email' => $m->email,
            'phone' => $m->phone,
            'package' => $m->package?->name,
            'joined' => ['display' => $m->joined_on->format('M j, Y'), 'raw' => $m->joined_on->toDateString()],
            'due' => ['display' => $m->next_due_on?->format('M j, Y'), 'raw' => $m->next_due_on?->toDateString()],
            'status' => $label[$m->uiStatus()],
        ])->all();

        return [
            'Members',
            [[
                'columns' => [
                    'code' => ['label' => 'ID'], 'name' => ['label' => 'Name'], 'email' => ['label' => 'Email'], 'phone' => ['label' => 'Phone'],
                    'package' => ['label' => 'Package'], 'joined' => ['label' => 'Joined'], 'due' => ['label' => 'Next due'], 'status' => ['label' => 'Status'],
                ],
                'rows' => $rows,
                'empty' => 'No members match this filter.',
            ]],
            [
                'subtitle' => MemberController::TABS[$tab].' members'.($request->query('q') ? ' matching "'.$request->query('q').'"' : ''),
                'summary' => [
                    ['label' => 'Members listed', 'value' => (string) $members->count()],
                    ['label' => 'Active', 'value' => (string) $members->where('status', 'active')->count()],
                    ['label' => 'Overdue', 'value' => (string) $members->filter->isDefaulter()->count()],
                ],
            ],
            'landscape',
            'members-'.$tab,
        ];
    }

    private function defaulters(Request $request): array
    {
        $today = today()->toDateString();
        $overdue = Member::with('package')->where('status', 'active')->where('next_due_on', '<', $today)->orderBy('next_due_on')->get();
        $expiring = Member::with('package')->where('status', 'active')
            ->whereBetween('package_ends_on', [$today, today()->addDays(7)->toDateString()])->orderBy('package_ends_on')->get();
        $owed = $overdue->sum(fn (Member $m) => ($m->package?->price_cents ?? 0) / 100);

        return [
            'Defaulters report',
            [
                [
                    'title' => 'Overdue payments',
                    'columns' => [
                        'code' => ['label' => 'ID'], 'name' => ['label' => 'Name'], 'phone' => ['label' => 'Phone'], 'package' => ['label' => 'Package'],
                        'due' => ['label' => 'Was due'], 'days' => ['label' => 'Days overdue', 'align' => 'right'], 'amount' => ['label' => 'Amount', 'align' => 'right'],
                    ],
                    'rows' => $overdue->map(fn (Member $m) => [
                        'code' => $m->code(), 'name' => $m->name, 'phone' => $m->phone, 'package' => $m->package?->name,
                        'due' => ['display' => $m->next_due_on->format('M j, Y'), 'raw' => $m->next_due_on->toDateString()],
                        'days' => (string) $m->daysOverdue(),
                        'amount' => self::money(($m->package?->price_cents ?? 0) / 100),
                    ])->all(),
                    'empty' => 'Nobody is overdue.',
                ],
                [
                    'title' => 'Packages ending in the next 7 days',
                    'columns' => [
                        'code' => ['label' => 'ID'], 'name' => ['label' => 'Name'], 'phone' => ['label' => 'Phone'], 'package' => ['label' => 'Package'],
                        'ends' => ['label' => 'Ends'], 'left' => ['label' => 'Days left', 'align' => 'right'],
                    ],
                    'rows' => $expiring->map(fn (Member $m) => [
                        'code' => $m->code(), 'name' => $m->name, 'phone' => $m->phone, 'package' => $m->package?->name,
                        'ends' => ['display' => $m->package_ends_on->format('M j, Y'), 'raw' => $m->package_ends_on->toDateString()],
                        'left' => (string) today()->diffInDays($m->package_ends_on),
                    ])->all(),
                    'empty' => 'Nothing ends this week.',
                ],
            ],
            [
                'subtitle' => 'As of '.today()->format('M j, Y'),
                'summary' => [
                    ['label' => 'Overdue members', 'value' => (string) $overdue->count()],
                    ['label' => 'Waiting to be collected', 'value' => Money::format($owed)],
                    ['label' => 'Ending this week', 'value' => (string) $expiring->count()],
                ],
            ],
            'landscape',
            'defaulters',
        ];
    }

    private function instructors(Request $request): array
    {
        $instructors = Instructor::orderBy('name')->get();
        $monthly = fn (Instructor $i) => ($i->pay_frequency === 'weekly' ? $i->pay_cents * 52 / 12 : $i->pay_cents) / 100;

        return [
            'Instructors and payroll',
            [[
                'columns' => [
                    'name' => ['label' => 'Name'], 'email' => ['label' => 'Email'], 'phone' => ['label' => 'Phone'],
                    'pay' => ['label' => 'Pay', 'align' => 'right'], 'freq' => ['label' => 'Frequency'],
                    'monthly' => ['label' => 'Per month', 'align' => 'right'], 'hired' => ['label' => 'Hired'], 'status' => ['label' => 'Status'],
                ],
                'rows' => $instructors->map(fn (Instructor $i) => [
                    'name' => $i->name, 'email' => $i->email, 'phone' => $i->phone,
                    'pay' => self::money($i->pay()), 'freq' => ucfirst($i->pay_frequency), 'monthly' => self::money($monthly($i)),
                    'hired' => ['display' => $i->hired_on->format('M j, Y'), 'raw' => $i->hired_on->toDateString()],
                    'status' => $i->active ? 'Active' : 'Inactive',
                ])->all(),
                'empty' => 'No instructors yet.',
            ]],
            ['summary' => [
                ['label' => 'Active instructors', 'value' => (string) $instructors->where('active', true)->count()],
                ['label' => 'Monthly payroll', 'value' => Money::format($instructors->where('active', true)->sum($monthly))],
            ]],
            'landscape',
            'instructors',
        ];
    }

    private function packages(Request $request): array
    {
        $packages = Package::withCount(['members as active_count' => fn ($q) => $q->where('status', 'active')])->orderBy('name')->get();

        return [
            'Membership packages',
            [[
                'columns' => [
                    'name' => ['label' => 'Package'], 'price' => ['label' => 'Price', 'align' => 'right'], 'term' => ['label' => 'Billing'],
                    'members' => ['label' => 'Active members', 'align' => 'right'], 'status' => ['label' => 'Status'],
                ],
                'rows' => $packages->map(fn (Package $p) => [
                    'name' => $p->name, 'price' => self::money($p->price()),
                    'term' => $p->duration_months == 1 ? 'Monthly' : $p->duration_months.' months',
                    'members' => (string) $p->active_count, 'status' => $p->active ? 'Active' : 'Inactive',
                ])->all(),
                'empty' => 'No packages yet.',
            ]],
            [],
            'portrait',
            'packages',
        ];
    }

    /** Cash ledger: money in (payments) and money out (expenses), oldest first, with a running balance. */
    private function ledger(Request $request): array
    {
        $period = Period::fromRequest($request);
        $orgId = Tenant::id();

        $in = $period->apply(Transaction::with('reference')->where('organization_id', $orgId)->where('direction', 'credit'), 'occurred_on')->get()
            ->map(fn (Transaction $t) => ['date' => $t->occurred_on, 'id' => 'INV-'.str_pad((string) $t->id, 6, '0', STR_PAD_LEFT), 'desc' => $t->description,
                'who' => $t->reference?->name, 'cat' => 'Membership', 'in' => $t->amount(), 'out' => 0.0]);
        $out = $period->apply(Expense::where('organization_id', $orgId), 'spent_on')->get()
            ->map(fn (Expense $e) => ['date' => $e->spent_on, 'id' => 'EXP-'.str_pad((string) $e->id, 6, '0', STR_PAD_LEFT), 'desc' => $e->description ?: ucfirst($e->category),
                'who' => null, 'cat' => ucfirst($e->category), 'in' => 0.0, 'out' => $e->amount()]);

        $balance = 0.0;
        $rows = $in->concat($out)->sortBy(fn ($r) => $r['date']->format('Ymd').$r['id'])->values()->map(function ($r) use (&$balance) {
            $balance += $r['in'] - $r['out'];

            return [
                'date' => ['display' => $r['date']->format('M j, Y'), 'raw' => $r['date']->toDateString()],
                'ref' => $r['id'], 'desc' => $r['desc'], 'who' => $r['who'], 'cat' => $r['cat'],
                'in' => $r['in'] ? self::money($r['in']) : '', 'out' => $r['out'] ? self::money($r['out']) : '',
                'balance' => self::money($balance),
            ];
        })->all();

        $totalIn = $in->sum('in');
        $totalOut = $out->sum('out');

        return [
            'Cash ledger',
            [[
                'columns' => [
                    'date' => ['label' => 'Date'], 'ref' => ['label' => 'Reference'], 'desc' => ['label' => 'Description'], 'who' => ['label' => 'Member'],
                    'cat' => ['label' => 'Category'], 'in' => ['label' => 'Money in', 'align' => 'right'], 'out' => ['label' => 'Money out', 'align' => 'right'],
                    'balance' => ['label' => 'Balance', 'align' => 'right'],
                ],
                'rows' => $rows,
            ]],
            ['subtitle' => $period->label(), 'summary' => [
                ['label' => 'Money in', 'value' => Money::format($totalIn)],
                ['label' => 'Money out', 'value' => Money::format($totalOut)],
                ['label' => 'Net', 'value' => Money::format($totalIn - $totalOut)],
            ]],
            'landscape',
            'ledger-'.$period->key,
        ];
    }

    private function expenses(Request $request): array
    {
        $period = Period::fromRequest($request);
        $expenses = $period->apply(Expense::where('organization_id', Tenant::id()), 'spent_on')->orderBy('spent_on')->get();

        return [
            'Expenses',
            [[
                'columns' => ['date' => ['label' => 'Date'], 'cat' => ['label' => 'Category'], 'desc' => ['label' => 'Description'], 'amount' => ['label' => 'Amount', 'align' => 'right']],
                'rows' => $expenses->map(fn (Expense $e) => [
                    'date' => ['display' => $e->spent_on->format('M j, Y'), 'raw' => $e->spent_on->toDateString()],
                    'cat' => ucfirst($e->category), 'desc' => $e->description, 'amount' => self::money($e->amount()),
                ])->all(),
                'empty' => 'No expenses in this period.',
            ]],
            ['subtitle' => $period->label(), 'summary' => [
                ['label' => 'Total expenses', 'value' => Money::format($expenses->sum(fn ($e) => $e->amount()))],
                ['label' => 'Entries', 'value' => (string) $expenses->count()],
            ]],
            'portrait',
            'expenses-'.$period->key,
        ];
    }

    /** Profit and loss for the chosen period. */
    private function summary(Request $request): array
    {
        $report = AccountingController::summaryData(Period::fromRequest($request));

        return [
            'Profit and loss',
            [
                [
                    'title' => 'Income',
                    'columns' => ['label' => ['label' => 'Source'], 'count' => ['label' => 'Payments', 'align' => 'right'], 'amount' => ['label' => 'Amount', 'align' => 'right']],
                    'rows' => collect($report['incomeByType'])->map(fn ($r) => ['label' => $r['label'], 'count' => (string) $r['count'], 'amount' => self::money($r['amount'])])->all(),
                ],
                [
                    'title' => 'Expenses by category',
                    'columns' => ['label' => ['label' => 'Category'], 'count' => ['label' => 'Entries', 'align' => 'right'], 'amount' => ['label' => 'Amount', 'align' => 'right']],
                    'rows' => collect($report['expensesByCategory'])->map(fn ($r) => ['label' => $r['label'], 'count' => (string) $r['count'], 'amount' => self::money($r['amount'])])->all(),
                ],
                [
                    'title' => 'Month by month',
                    'columns' => ['month' => ['label' => 'Month'], 'income' => ['label' => 'Income', 'align' => 'right'], 'expenses' => ['label' => 'Expenses', 'align' => 'right'], 'net' => ['label' => 'Net', 'align' => 'right']],
                    'rows' => collect($report['monthly'])->map(fn ($r) => ['month' => $r['label'], 'income' => self::money($r['income']), 'expenses' => self::money($r['expenses']), 'net' => self::money($r['income'] - $r['expenses'])])->all(),
                ],
            ],
            ['subtitle' => $report['period']->label(), 'summary' => [
                ['label' => 'Income', 'value' => Money::format($report['income'])],
                ['label' => 'Expenses', 'value' => Money::format($report['expenses'])],
                ['label' => 'Net profit', 'value' => Money::format($report['income'] - $report['expenses'])],
            ]],
            'portrait',
            'profit-and-loss-'.$report['period']->key,
        ];
    }

    /** Payment statement for one member. */
    private function statement(Request $request): array
    {
        $member = Member::with('package')->findOrFail((int) $request->query('member'));
        $payments = $member->payments()->orderBy('occurred_on')->orderBy('id')->get();

        return [
            'Payment statement',
            [[
                'columns' => ['date' => ['label' => 'Date'], 'ref' => ['label' => 'Invoice'], 'desc' => ['label' => 'Description'], 'amount' => ['label' => 'Amount', 'align' => 'right']],
                'rows' => $payments->map(fn (Transaction $t) => [
                    'date' => ['display' => $t->occurred_on->format('M j, Y'), 'raw' => $t->occurred_on->toDateString()],
                    'ref' => 'INV-'.str_pad((string) $t->id, 6, '0', STR_PAD_LEFT), 'desc' => $t->description, 'amount' => self::money($t->amount()),
                ])->all(),
                'empty' => 'No payments recorded yet.',
            ]],
            ['subtitle' => $member->name.' · '.$member->code().' · '.($member->package?->name ?? 'No package'), 'summary' => [
                ['label' => 'Total paid', 'value' => Money::format($payments->sum(fn ($t) => $t->amount()))],
                ['label' => 'Payments', 'value' => (string) $payments->count()],
                ['label' => 'Next due', 'value' => $member->next_due_on?->format('M j, Y') ?? 'Not set'],
            ]],
            'portrait',
            'statement-'.$member->code(),
        ];
    }
}
