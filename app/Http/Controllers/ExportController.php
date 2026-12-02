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
        $label = ['active' => __('Active'), 'overdue' => __('Overdue'), 'expiring' => __('Expiring soon'), 'cancelled' => __('Cancelled')];

        $rows = $members->map(fn (Member $m) => [
            'code' => $m->code(),
            'name' => $m->name,
            'email' => $m->email,
            'phone' => $m->phone,
            'package' => $m->package?->name,
            'joined' => ['display' => \App\Support\Fmt::date($m->joined_on), 'raw' => $m->joined_on->toDateString()],
            'due' => ['display' => \App\Support\Fmt::date($m->next_due_on), 'raw' => $m->next_due_on?->toDateString()],
            'status' => $label[$m->uiStatus()],
        ])->all();

        return [
            __('Members'),
            [[
                'columns' => [
                    'code' => ['label' => __('ID')], 'name' => ['label' => __('Name')], 'email' => ['label' => __('Email')], 'phone' => ['label' => __('Phone')],
                    'package' => ['label' => __('Package')], 'joined' => ['label' => __('Joined')], 'due' => ['label' => __('Next due')], 'status' => ['label' => __('Status')],
                ],
                'rows' => $rows,
                'empty' => __('No members match this filter.'),
            ]],
            [
                'subtitle' => $request->query('q') ? __(':tab members matching ":q"', ['tab' => __(MemberController::TABS[$tab]), 'q' => $request->query('q')]) : __(':tab members', ['tab' => __(MemberController::TABS[$tab])]),
                'summary' => [
                    ['label' => __('Members listed'), 'value' => (string) $members->count()],
                    ['label' => __('Active'), 'value' => (string) $members->where('status', 'active')->count()],
                    ['label' => __('Overdue'), 'value' => (string) $members->filter->isDefaulter()->count()],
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
            __('Defaulters report'),
            [
                [
                    'title' => __('Overdue payments'),
                    'columns' => [
                        'code' => ['label' => __('ID')], 'name' => ['label' => __('Name')], 'phone' => ['label' => __('Phone')], 'package' => ['label' => __('Package')],
                        'due' => ['label' => __('Was due')], 'days' => ['label' => __('Days overdue'), 'align' => 'right'], 'amount' => ['label' => __('Amount'), 'align' => 'right'],
                    ],
                    'rows' => $overdue->map(fn (Member $m) => [
                        'code' => $m->code(), 'name' => $m->name, 'phone' => $m->phone, 'package' => $m->package?->name,
                        'due' => ['display' => \App\Support\Fmt::date($m->next_due_on), 'raw' => $m->next_due_on->toDateString()],
                        'days' => (string) $m->daysOverdue(),
                        'amount' => self::money(($m->package?->price_cents ?? 0) / 100),
                    ])->all(),
                    'empty' => __('Nobody is overdue.'),
                ],
                [
                    'title' => __('Packages ending in the next 7 days'),
                    'columns' => [
                        'code' => ['label' => __('ID')], 'name' => ['label' => __('Name')], 'phone' => ['label' => __('Phone')], 'package' => ['label' => __('Package')],
                        'ends' => ['label' => __('Ends')], 'left' => ['label' => __('Days left'), 'align' => 'right'],
                    ],
                    'rows' => $expiring->map(fn (Member $m) => [
                        'code' => $m->code(), 'name' => $m->name, 'phone' => $m->phone, 'package' => $m->package?->name,
                        'ends' => ['display' => \App\Support\Fmt::date($m->package_ends_on), 'raw' => $m->package_ends_on->toDateString()],
                        'left' => (string) today()->diffInDays($m->package_ends_on),
                    ])->all(),
                    'empty' => __('Nothing ends this week.'),
                ],
            ],
            [
                'subtitle' => __('As of :date', ['date' => \App\Support\Fmt::date(today())]),
                'summary' => [
                    ['label' => __('Overdue members'), 'value' => (string) $overdue->count()],
                    ['label' => __('Waiting to be collected'), 'value' => Money::format($owed)],
                    ['label' => __('Ending this week'), 'value' => (string) $expiring->count()],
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
            __('Instructors and payroll'),
            [[
                'columns' => [
                    'name' => ['label' => __('Name')], 'email' => ['label' => __('Email')], 'phone' => ['label' => __('Phone')],
                    'pay' => ['label' => __('Pay'), 'align' => 'right'], 'freq' => ['label' => __('Frequency')],
                    'monthly' => ['label' => __('Per month'), 'align' => 'right'], 'hired' => ['label' => __('Hired')], 'status' => ['label' => __('Status')],
                ],
                'rows' => $instructors->map(fn (Instructor $i) => [
                    'name' => $i->name, 'email' => $i->email, 'phone' => $i->phone,
                    'pay' => self::money($i->pay()), 'freq' => __(ucfirst($i->pay_frequency)), 'monthly' => self::money($monthly($i)),
                    'hired' => ['display' => \App\Support\Fmt::date($i->hired_on), 'raw' => $i->hired_on->toDateString()],
                    'status' => $i->active ? __('Active') : __('Inactive'),
                ])->all(),
                'empty' => __('No instructors yet.'),
            ]],
            ['summary' => [
                ['label' => __('Active instructors'), 'value' => (string) $instructors->where('active', true)->count()],
                ['label' => __('Monthly payroll'), 'value' => Money::format($instructors->where('active', true)->sum($monthly))],
            ]],
            'landscape',
            'instructors',
        ];
    }

    private function packages(Request $request): array
    {
        $packages = Package::withCount(['members as active_count' => fn ($q) => $q->where('status', 'active')])->orderBy('name')->get();

        return [
            __('Membership packages'),
            [[
                'columns' => [
                    'name' => ['label' => __('Package')], 'price' => ['label' => __('Price'), 'align' => 'right'], 'term' => ['label' => __('Billing')],
                    'members' => ['label' => __('Active members'), 'align' => 'right'], 'status' => ['label' => __('Status')],
                ],
                'rows' => $packages->map(fn (Package $p) => [
                    'name' => $p->name, 'price' => self::money($p->price()),
                    'term' => $p->duration_months == 1 ? __('Monthly') : __(':count months', ['count' => $p->duration_months]),
                    'members' => (string) $p->active_count, 'status' => $p->active ? __('Active') : __('Inactive'),
                ])->all(),
                'empty' => __('No packages yet.'),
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
            ->map(fn (Transaction $t) => ['date' => $t->occurred_on, 'id' => 'INV-'.str_pad((string) $t->id, 6, '0', STR_PAD_LEFT), 'desc' => \App\Support\Fmt::ledger($t->description),
                'who' => $t->reference?->name, 'cat' => __('Membership'), 'in' => $t->amount(), 'out' => 0.0]);
        $out = $period->apply(Expense::where('organization_id', $orgId), 'spent_on')->get()
            ->map(fn (Expense $e) => ['date' => $e->spent_on, 'id' => 'EXP-'.str_pad((string) $e->id, 6, '0', STR_PAD_LEFT), 'desc' => $e->description ?: __(AccountingController::CATEGORIES[$e->category] ?? ucfirst($e->category)),
                'who' => null, 'cat' => __(AccountingController::CATEGORIES[$e->category] ?? ucfirst($e->category)), 'in' => 0.0, 'out' => $e->amount()]);

        $balance = 0.0;
        $rows = $in->concat($out)->sortBy(fn ($r) => $r['date']->format('Ymd').$r['id'])->values()->map(function ($r) use (&$balance) {
            $balance += $r['in'] - $r['out'];

            return [
                'date' => ['display' => \App\Support\Fmt::date($r['date']), 'raw' => $r['date']->toDateString()],
                'ref' => $r['id'], 'desc' => $r['desc'], 'who' => $r['who'], 'cat' => $r['cat'],
                'in' => $r['in'] ? self::money($r['in']) : '', 'out' => $r['out'] ? self::money($r['out']) : '',
                'balance' => self::money($balance),
            ];
        })->all();

        $totalIn = $in->sum('in');
        $totalOut = $out->sum('out');

        return [
            __('Cash ledger'),
            [[
                'columns' => [
                    'date' => ['label' => __('Date')], 'ref' => ['label' => __('Reference')], 'desc' => ['label' => __('Description')], 'who' => ['label' => __('Member')],
                    'cat' => ['label' => __('Category')], 'in' => ['label' => __('Money in'), 'align' => 'right'], 'out' => ['label' => __('Money out'), 'align' => 'right'],
                    'balance' => ['label' => __('Balance'), 'align' => 'right'],
                ],
                'rows' => $rows,
            ]],
            ['subtitle' => $period->label(), 'summary' => [
                ['label' => __('Money in'), 'value' => Money::format($totalIn)],
                ['label' => __('Money out'), 'value' => Money::format($totalOut)],
                ['label' => __('Net'), 'value' => Money::format($totalIn - $totalOut)],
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
            __('Expenses'),
            [[
                'columns' => ['date' => ['label' => __('Date')], 'cat' => ['label' => __('Category')], 'desc' => ['label' => __('Description')], 'amount' => ['label' => __('Amount'), 'align' => 'right']],
                'rows' => $expenses->map(fn (Expense $e) => [
                    'date' => ['display' => \App\Support\Fmt::date($e->spent_on), 'raw' => $e->spent_on->toDateString()],
                    'cat' => __(AccountingController::CATEGORIES[$e->category] ?? ucfirst($e->category)), 'desc' => $e->description, 'amount' => self::money($e->amount()),
                ])->all(),
                'empty' => __('No expenses in this period.'),
            ]],
            ['subtitle' => $period->label(), 'summary' => [
                ['label' => __('Total expenses'), 'value' => Money::format($expenses->sum(fn ($e) => $e->amount()))],
                ['label' => __('Entries'), 'value' => (string) $expenses->count()],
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
            __('Profit and loss'),
            [
                [
                    'title' => __('Income'),
                    'columns' => ['label' => ['label' => __('Source')], 'count' => ['label' => __('Payments'), 'align' => 'right'], 'amount' => ['label' => __('Amount'), 'align' => 'right']],
                    'rows' => collect($report['incomeByType'])->map(fn ($r) => ['label' => __($r['label']), 'count' => (string) $r['count'], 'amount' => self::money($r['amount'])])->all(),
                ],
                [
                    'title' => __('Expenses by category'),
                    'columns' => ['label' => ['label' => __('Category')], 'count' => ['label' => __('Entries'), 'align' => 'right'], 'amount' => ['label' => __('Amount'), 'align' => 'right']],
                    'rows' => collect($report['expensesByCategory'])->map(fn ($r) => ['label' => __($r['label']), 'count' => (string) $r['count'], 'amount' => self::money($r['amount'])])->all(),
                ],
                [
                    'title' => __('Month by month'),
                    'columns' => ['month' => ['label' => __('Month')], 'income' => ['label' => __('Income'), 'align' => 'right'], 'expenses' => ['label' => __('Expenses'), 'align' => 'right'], 'net' => ['label' => __('Net'), 'align' => 'right']],
                    'rows' => collect($report['monthly'])->map(fn ($r) => ['month' => $r['label'], 'income' => self::money($r['income']), 'expenses' => self::money($r['expenses']), 'net' => self::money($r['income'] - $r['expenses'])])->all(),
                ],
            ],
            ['subtitle' => $report['period']->label(), 'summary' => [
                ['label' => __('Income'), 'value' => Money::format($report['income'])],
                ['label' => __('Expenses'), 'value' => Money::format($report['expenses'])],
                ['label' => __('Net profit'), 'value' => Money::format($report['income'] - $report['expenses'])],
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
            __('Payment statement'),
            [[
                'columns' => ['date' => ['label' => __('Date')], 'ref' => ['label' => __('Invoice')], 'desc' => ['label' => __('Description')], 'amount' => ['label' => __('Amount'), 'align' => 'right']],
                'rows' => $payments->map(fn (Transaction $t) => [
                    'date' => ['display' => \App\Support\Fmt::date($t->occurred_on), 'raw' => $t->occurred_on->toDateString()],
                    'ref' => 'INV-'.str_pad((string) $t->id, 6, '0', STR_PAD_LEFT), 'desc' => \App\Support\Fmt::ledger($t->description), 'amount' => self::money($t->amount()),
                ])->all(),
                'empty' => __('No payments recorded yet.'),
            ]],
            ['subtitle' => $member->name.' · '.$member->code().' · '.($member->package?->name ?? __('No package')), 'summary' => [
                ['label' => __('Total paid'), 'value' => Money::format($payments->sum(fn ($t) => $t->amount()))],
                ['label' => __('Payments'), 'value' => (string) $payments->count()],
                ['label' => __('Next due'), 'value' => \App\Support\Fmt::date($member->next_due_on) ?: __('Not set')],
            ]],
            'portrait',
            'statement-'.$member->code(),
        ];
    }
}
