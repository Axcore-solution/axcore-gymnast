<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Pdf\InvoiceBuilder;
use Axcore\CoreSaas\Support\Pdf;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InvoiceController extends Controller
{
    public function show(Request $request, int $transaction, InvoiceBuilder $builder): Response
    {
        // Transactions are not tenant-scoped models, so the organization check is explicit.
        $transaction = Transaction::where('organization_id', Tenant::id())->findOrFail($transaction);
        $member = $transaction->reference_type === Member::class ? Member::find($transaction->reference_id) : null;
        $number = 'INV-'.str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT);

        $pdf = $builder->build(Tenant::current(), [
            'invoice_number' => $number,
            'issued_on' => $transaction->occurred_on->toDateString(),
            'billed_to' => $member?->name ?? __('Member'),
            'billed_to_lines' => $member ? [$member->code(), $member->email, $member->phone] : [],
            'lines' => [['description' => \App\Support\Fmt::ledger($transaction->description), 'amount' => $transaction->amount()]],
            'status' => __('Paid'),
        ]);

        return Pdf::respond($pdf, strtolower($number).'.pdf', download: $request->boolean('download'), pageNumbers: false);
    }
}
