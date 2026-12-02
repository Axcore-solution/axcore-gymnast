<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Axcore\CoreSaas\Support\Pdf;
use Barryvdh\DomPDF\PDF as PdfInstance;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class WaiverController extends Controller
{
    public function show(Request $request, Member $member): Response
    {
        return Pdf::respond(self::build($member), 'waiver-'.Str::slug($member->code()).'.pdf', download: $request->boolean('download'));
    }

    public static function build(Member $member): PdfInstance
    {
        return Pdf::make('pdf.waiver', Pdf::brandData($member->organization) + [
            'member' => $member,
            'signature' => $member->signatureDataUri(),
        ]);
    }
}
