<?php

namespace App\Mail;

use App\Models\OrgSignup;
use App\Support\Fmt;
use Axcore\CoreSaas\Mail\BrandedMailable;
use Axcore\CoreSaas\Models\Organization;
use Axcore\CoreSaas\Models\PlanSubscription;

/** Branded emails around the free trial: welcome, "ends in 3 days" and "has ended". */
class TrialMail extends BrandedMailable
{
    private static function endDate(Organization $org, PlanSubscription $sub): string
    {
        $tz = OrgSignup::where('organization_id', $org->id)->value('timezone');
        $end = $sub->trial_ends_at->copy();
        try {
            $end->setTimezone($tz ?: 'UTC');
        } catch (\Throwable) {
        }

        return Fmt::date($end);
    }

    private static function button(Organization $org, string $url, string $label): string
    {
        return '<p style="margin:22px 0"><a href="'.e($url).'" style="display:inline-block;background:'.e($org->brandColor()).';color:#ffffff;text-decoration:none;font-weight:bold;padding:13px 24px;border-radius:10px">'.e($label).'</a></p>';
    }

    public static function welcome(Organization $org, PlanSubscription $sub, string $ownerName): static
    {
        $date = self::endDate($org, $sub);

        return new static(
            $org,
            __('Welcome to Gymnast: your 14-day free trial has started'),
            '<p>'.e(__('Hi :name,', ['name' => $ownerName])).'</p>'
                .'<p>'.__('Your Gymnast account for :org is ready. You have full access to every feature, with no limits, until :date.', ['org' => '<b>'.e($org->name).'</b>', 'date' => '<b>'.e($date).'</b>']).'</p>'
                .self::button($org, url('/login'), __('Log in to Gymnast'))
                .'<p><b>'.e(__('What to do first')).'</b></p>'
                .'<ol style="margin:0 0 14px 18px;padding:0;line-height:1.8">'
                .'<li>'.e(__('Add your gym logo and billing details in Gym profile.')).'</li>'
                .'<li>'.e(__('Create your membership packages and prices.')).'</li>'
                .'<li>'.e(__('Enroll your first member: the waiver, ID card and invoice are created automatically.')).'</li>'
                .'</ol>'
                .'<p>'.e(__('No credit card is needed to try Gymnast. You can choose a plan any time from Billing.')).'</p>'
                .'<p>'.e(__('Questions? Write to mail@axcore.org and we will help you.')).'</p>',
        );
    }

    public static function reminder(Organization $org, PlanSubscription $sub, string $ownerName, bool $ended): static
    {
        $date = self::endDate($org, $sub);
        $billing = url('/billing');

        if ($ended) {
            return new static(
                $org,
                __('Your Gymnast free trial has ended: your data is safe'),
                '<p>'.e(__('Hi :name,', ['name' => $ownerName])).'</p>'
                    .'<p>'.__('Your 14-day free trial of Gymnast for :org ended on :date.', ['org' => '<b>'.e($org->name).'</b>', 'date' => '<b>'.e($date).'</b>']).'</p>'
                    .'<p>'.e(__('Your data is safe: nothing has been deleted. Choose a plan to pick up exactly where you left off.')).'</p>'
                    .self::button($org, $billing, __('Choose a plan'))
                    .'<p>'.e(__('Questions? Write to mail@axcore.org and we will help you.')).'</p>',
            );
        }

        return new static(
            $org,
            __('Your Gymnast free trial ends on :date', ['date' => $date]),
            '<p>'.e(__('Hi :name,', ['name' => $ownerName])).'</p>'
                .'<p>'.__('Your free trial of Gymnast for :org ends on :date.', ['org' => '<b>'.e($org->name).'</b>', 'date' => '<b>'.e($date).'</b>']).'</p>'
                .'<p>'.e(__('Choose a plan now to keep using Gymnast without a break. Your members, payments and settings stay exactly as they are.')).'</p>'
                .self::button($org, $billing, __('Choose a plan'))
                .'<p>'.e(__('Questions? Write to mail@axcore.org and we will help you.')).'</p>',
        );
    }
}
