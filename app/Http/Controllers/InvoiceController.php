<?php

namespace App\Http\Controllers;

use Axcore\CoreSaas\Models\Organization;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Pdf\InvoiceBuilder;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    public function show(Transaction $transaction, InvoiceBuilder $builder): StreamedResponse|Response
    {
        if ($transaction->organization_id !== Tenant::id()) {
            abort(404);
        }

        $organization = Organization::findOrFail($transaction->organization_id);
        $member = $transaction->reference; // the Member this payment belongs to

        $pdf = $builder->build($organization, [
            'invoice_number' => 'INV-'.str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT),
            'issued_on' => $transaction->occurred_on->toDateString(),
            'billed_to' => $member?->name ?? 'Member',
            'lines' => [
                ['description' => $transaction->description, 'amount' => $transaction->amount()],
            ],
        ]);

        return $pdf->stream('invoice-'.$transaction->id.'.pdf');
    }
}
