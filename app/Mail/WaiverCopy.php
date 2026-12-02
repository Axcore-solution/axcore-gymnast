<?php

namespace App\Mail;

use App\Models\Member;
use Axcore\CoreSaas\Mail\BrandedMailable;

class WaiverCopy extends BrandedMailable
{
    public function __construct(Member $member)
    {
        parent::__construct(
            organization: $member->organization,
            subjectLine: 'Your membership waiver - '.$member->organization->name,
            bodyHtml: '<p>Hi '.e($member->name).',</p>'
                .'<p>Thanks for enrolling at '.e($member->organization->name).'. Attached below is a copy of the liability waiver you signed on enrollment.</p>'
                .($member->waiver_signature_path
                    ? '<p><img src="'.$member->waiver_signature_path.'" style="height:60px;" alt="Signature"></p>'
                    : '<p>No digital signature was captured &mdash; a printed copy was signed in person.</p>'),
        );
    }
}
