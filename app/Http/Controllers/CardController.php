<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Axcore\CoreSaas\Pdf\CardBuilder;

class CardController extends Controller
{
    public function show(Member $member, CardBuilder $builder)
    {
        $pdf = $builder->build($member->organization, [
            'holder_name' => $member->name,
            'member_since' => $member->joined_on->toDateString(),
        ]);

        return $pdf->stream("membership-card-{$member->id}.pdf");
    }
}
