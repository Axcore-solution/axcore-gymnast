<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;

class WaiverController extends Controller
{
    public function show(Member $member)
    {
        $pdf = Pdf::loadView('pdf.waiver', ['member' => $member, 'organization' => $member->organization]);

        return $pdf->stream("waiver-{$member->id}.pdf");
    }
}
