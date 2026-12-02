<?php

namespace App\Console\Commands;

use App\Models\User;
use Axcore\CoreSaas\Models\Organization;
use Axcore\CoreSaas\Models\PlanSubscription;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Provisions a new gym after a demo call: creates the Organization, an owner User with a
 * generated password, and a 14-day trialing subscription. There is no public self-serve
 * signup for Gymnast (demo-only, per the product's own pricing model), so this is how every
 * gym gets onboarded.
 */
class CreateGymOrg extends Command
{
    protected $signature = 'gymnast:create-org {name : Gym name} {email : Owner email} {--trial-days=14} {--password= : Set a specific password instead of generating one}';

    protected $description = 'Create a new gym organization and its owner login after a demo';

    public function handle(): int
    {
        $name = $this->argument('name');
        $email = $this->argument('email');

        if (User::where('email', $email)->exists()) {
            $this->error("A user with email {$email} already exists.");
            return self::FAILURE;
        }

        $organization = Organization::create([
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'billing_email' => $email,
            'currency' => 'USD',
        ]);

        PlanSubscription::create([
            'organization_id' => $organization->id,
            'plan' => 'monthly',
            'status' => 'trialing',
            'trial_ends_at' => now()->addDays((int) $this->option('trial-days')),
        ]);

        $password = $this->option('password') ?: Str::password(12);

        $user = User::create([
            'organization_id' => $organization->id,
            'name' => $name.' Owner',
            'email' => $email,
            'password' => $password,
        ]);
        $user->assignRole(Role::findOrCreate('owner', 'web'));

        $this->info("Organization '{$name}' created (id {$organization->id}).");
        $this->info("Login: {$email}");
        $this->info("Password: {$password}");
        $this->warn('Share this password with the gym owner yourself (it is not emailed automatically).');

        return self::SUCCESS;
    }
}
