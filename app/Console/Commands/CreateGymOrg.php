<?php

namespace App\Console\Commands;

use App\Actions\ProvisionGymOrganization;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Provisions a new gym by hand (e.g. after a demo call): creates the Organization, an owner User
 * with a generated password, and a 14-day trialing subscription. Gyms can also sign up themselves
 * at /signup; both paths go through App\Actions\ProvisionGymOrganization.
 */
class CreateGymOrg extends Command
{
    protected $signature = 'gymnast:create-org {name : Gym name} {email : Owner email} {--trial-days=14} {--password= : Set a specific password instead of generating one}';

    protected $description = 'Create a new gym organization and its owner login after a demo';

    public function handle(ProvisionGymOrganization $provision): int
    {
        $name = $this->argument('name');
        $email = $this->argument('email');

        if (User::where('email', $email)->exists()) {
            $this->error("A user with email {$email} already exists.");
            return self::FAILURE;
        }

        $password = $this->option('password') ?: Str::password(12);

        $result = $provision->handle($name, $name.' Owner', $email, $password, [
            'trial_days' => (int) $this->option('trial-days'),
            'source' => 'admin',
        ]);

        $this->info("Organization '{$name}' created (id {$result['organization']->id}).");
        $this->info("Login: {$email}");
        $this->info("Password: {$password}");
        $this->warn('Share this password with the gym owner yourself (it is not emailed automatically).');

        return self::SUCCESS;
    }
}
