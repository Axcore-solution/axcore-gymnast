<?php

namespace App\Actions;

use App\Models\OrgSignup;
use App\Models\User;
use Axcore\CoreSaas\Models\Organization;
use Axcore\CoreSaas\Models\PlanSubscription;
use Axcore\CoreSaas\Support\Currencies;
use Axcore\CoreSaas\Support\Locales;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * The single place that creates a gym: Organization, owner User (role "owner"), a trialing
 * PlanSubscription and the Gymnast side record. Used by both the admin command
 * (gymnast:create-org) and the public self-serve signup, so they can never drift apart.
 */
class ProvisionGymOrganization
{
    /**
     * @param  array{trial_days?:int, currency?:string, locale?:string, phone?:?string, country?:?string, timezone?:?string, source?:string}  $options
     * @return array{organization: Organization, user: User, subscription: PlanSubscription}
     */
    public function handle(string $gymName, string $ownerName, string $email, string $password, array $options = []): array
    {
        $currency = isset($options['currency']) && Currencies::valid($options['currency']) ? strtoupper($options['currency']) : 'USD';
        $locale = isset($options['locale']) && Locales::valid($options['locale']) ? $options['locale'] : null;
        $trialDays = (int) ($options['trial_days'] ?? 14);

        return DB::transaction(function () use ($gymName, $ownerName, $email, $password, $options, $currency, $locale, $trialDays) {
            $organization = Organization::create([
                'name' => $gymName,
                'slug' => $this->uniqueSlug($gymName),
                'billing_email' => $email,
                'currency' => $currency,
                'locale' => $locale,
                'phone' => $options['phone'] ?? null,
            ]);

            $subscription = PlanSubscription::create([
                'organization_id' => $organization->id,
                'plan' => 'monthly',
                'status' => 'trialing',
                'trial_ends_at' => now()->addDays($trialDays),
            ]);

            $user = User::create([
                'organization_id' => $organization->id,
                'name' => $ownerName,
                'email' => $email,
                'password' => $password,
            ]);
            $user->assignRole(Role::findOrCreate('owner', 'web'));

            OrgSignup::create([
                'organization_id' => $organization->id,
                'source' => $options['source'] ?? 'admin',
                'country' => $options['country'] ?? null,
                'timezone' => $options['timezone'] ?? null,
            ]);

            return compact('organization', 'user', 'subscription');
        });
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug(Str::limit($name, 60, '')) ?: 'gym';

        do {
            $slug = $base.'-'.Str::lower(Str::random(4));
        } while (Organization::where('slug', $slug)->exists());

        return $slug;
    }
}
