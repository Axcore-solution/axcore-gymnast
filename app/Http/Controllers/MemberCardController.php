<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Axcore\CoreSaas\Pdf\CardBuilder;
use Axcore\CoreSaas\Support\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberCardController extends Controller
{
    public function show(Member $member, CardBuilder $builder): View
    {
        return view('members.card', ['member' => $member] + $builder->viewData($member->organization, self::cardData($member)));
    }

    public function pdf(Request $request, Member $member, CardBuilder $builder): Response
    {
        return Pdf::respond(
            $builder->build($member->organization, self::cardData($member)),
            'membership-card-'.Str::slug($member->code()).'.pdf',
            download: $request->boolean('download'),
            pageNumbers: false,
        );
    }

    public static function cardData(Member $member): array
    {
        $fixed = $member->package_ends_on !== null;

        return [
            'holder_name' => $member->name,
            'code' => $member->code(),
            'subtitle' => $member->package?->name,
            'valid_label' => $fixed ? __('Valid thru') : __('Member since'),
            'valid_value' => $fixed ? $member->package_ends_on->format('m/Y') : \App\Support\Fmt::monthYear($member->joined_on),
            'since' => \App\Support\Fmt::date($member->joined_on),
            'qr_url' => route('verify', $member->card_token),
        ];
    }
}
