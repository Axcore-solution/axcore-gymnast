<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

/**
 * Target of the QR code printed on membership cards. Front-desk staff who are signed in jump
 * straight to the member's profile; anyone else sees a minimal "is this card valid" page that
 * reveals no contact or payment details.
 */
class VerifyController extends Controller
{
    public function show(string $token): Response|RedirectResponse
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{16,40}$/', $token) === 1, 404);

        $member = Member::withoutGlobalScopes()->with(['organization', 'package'])->where('card_token', $token)->firstOrFail();

        if (auth()->check() && auth()->user()->organization_id === $member->organization_id) {
            return redirect()->route('members.show', $member);
        }

        $parts = preg_split('/\s+/u', trim($member->name), -1, PREG_SPLIT_NO_EMPTY);
        $displayName = $parts[0].(count($parts) > 1 ? ' '.mb_substr(end($parts), 0, 1).'.' : '');

        return response()
            ->view('verify', [
                'member' => $member,
                'org' => $member->organization,
                'displayName' => $displayName,
                'valid' => $member->status === 'active' && ! $member->isDefaulter() && ! ($member->package_ends_on && $member->package_ends_on->lt(today())),
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
