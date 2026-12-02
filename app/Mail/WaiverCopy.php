<?php

namespace App\Mail;

use App\Http\Controllers\WaiverController;
use App\Models\Member;
use Axcore\CoreSaas\Mail\BrandedMailable;
use Illuminate\Support\Str;

class WaiverCopy extends BrandedMailable
{
    public function __construct(public Member $member)
    {
        $org = $member->organization;

        parent::__construct(
            organization: $org,
            subjectLine: 'Welcome to '.$org->name.' - your membership details',
            bodyHtml: '<p>Hi '.e($member->name).',</p>'
                .'<p>Welcome to <b>'.e($org->name).'</b>! Your membership is active.</p>'
                .'<table role="presentation" cellpadding="0" cellspacing="0" style="margin:14px 0;background:#f6f7fb;border-radius:10px;width:100%">'
                .'<tr><td style="padding:14px 16px;font-size:14px;line-height:1.7;color:#2b3147">'
                .'<b>Member ID:</b> '.e($member->code()).'<br>'
                .'<b>Package:</b> '.e($member->package?->name ?? '-').'<br>'
                .'<b>Joined:</b> '.e($member->joined_on->format('M j, Y'))
                .'</td></tr></table>'
                .'<p>A copy of the liability waiver you '.($member->waiver_signed_at ? 'signed' : 'will sign at the front desk').' is attached to this email for your records.</p>',
        );
    }

    public function build(): static
    {
        return parent::build()->attachData(
            WaiverController::build($this->member)->output(),
            'waiver-'.Str::slug($this->member->code()).'.pdf',
            ['mime' => 'application/pdf'],
        );
    }
}
