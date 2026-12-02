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
            subjectLine: __('Welcome to :org - your membership details', ['org' => $org->name]),
            bodyHtml: '<p>'.e(__('Hi :name,', ['name' => $member->name])).'</p>'
                .'<p>'.__('Welcome to :org! Your membership is active.', ['org' => '<b>'.e($org->name).'</b>']).'</p>'
                .'<table role="presentation" cellpadding="0" cellspacing="0" style="margin:14px 0;background:#f6f7fb;border-radius:10px;width:100%">'
                .'<tr><td style="padding:14px 16px;font-size:14px;line-height:1.7;color:#2b3147">'
                .'<b>'.e(__('Member ID:')).'</b> '.e($member->code()).'<br>'
                .'<b>'.e(__('Package:')).'</b> '.e($member->package?->name ?? '-').'<br>'
                .'<b>'.e(__('Joined:')).'</b> '.e(\App\Support\Fmt::date($member->joined_on))
                .'</td></tr></table>'
                .'<p>'.e($member->waiver_signed_at ? __('A copy of the liability waiver you signed is attached to this email for your records.') : __('A copy of the liability waiver you will sign at the front desk is attached to this email for your records.')).'</p>',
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
