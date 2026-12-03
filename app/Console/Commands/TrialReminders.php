<?php

namespace App\Console\Commands;

use App\Mail\TrialMail;
use App\Models\OrgSignup;
use App\Models\User;
use Axcore\CoreSaas\Models\PlanSubscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Emails the owner 3 days before the free trial ends and again on the day it ends ("your data is
 * safe, choose a plan"). Runs daily from the scheduler. Every reminder is sent at most once per
 * gym (marker columns on org_signups), so running it twice is harmless.
 */
class TrialReminders extends Command
{
    protected $signature = 'gymnast:trial-reminders {--org= : Only this organization id (for testing)}';

    protected $description = 'Send the 3-days-left and trial-ended reminder emails to gym owners';

    public function handle(): int
    {
        $sent = 0;

        PlanSubscription::where('status', 'trialing')->whereNotNull('trial_ends_at')
            ->when($this->option('org'), fn ($q, $id) => $q->where('organization_id', (int) $id))
            ->with('organization')->each(function (PlanSubscription $sub) use (&$sent) {
            $org = $sub->organization;
            if (! $org) {
                return;
            }

            // "soon": ends within the next 3 days. "ended": ended in the last 3 days (older trials are left alone).
            $ended = $sub->trial_ends_at->isPast();
            if ($ended && $sub->trial_ends_at->lt(now()->subDays(3))) {
                return;
            }
            if (! $ended && $sub->trial_ends_at->gt(now()->addDays(3))) {
                return;
            }

            $owner = User::role('owner')->where('organization_id', $org->id)->orderBy('id')->first();
            if (! $owner) {
                return;
            }

            $column = $ended ? 'trial_reminder_end_sent_at' : 'trial_reminder_3d_sent_at';
            OrgSignup::firstOrCreate(['organization_id' => $org->id], ['source' => 'admin']);

            // Claim the marker atomically first so two overlapping runs can never both send.
            $claimed = OrgSignup::where('organization_id', $org->id)->whereNull($column)->update([$column => now()]);
            if (! $claimed) {
                return;
            }

            try {
                $locale = in_array($org->locale, \Axcore\CoreSaas\Support\Locales::codes(), true) ? $org->locale : 'en_US';
                $previous = app()->getLocale();
                app()->setLocale($locale); // the mail body is translated when the mailable is built
                try {
                    $mail = TrialMail::reminder($org, $sub, $owner->name, $ended);
                } finally {
                    app()->setLocale($previous);
                }
                Mail::to($owner->email)->send($mail);
                $sent++;
                $this->line(($ended ? 'ended' : 'soon').": {$owner->email}");
            } catch (\Throwable $e) {
                OrgSignup::where('organization_id', $org->id)->update([$column => null]); // try again tomorrow
                report($e);
                $this->error("Could not email {$owner->email}: {$e->getMessage()}");
            }
        });

        $this->info("Trial reminders sent: {$sent}");

        return self::SUCCESS;
    }
}
