<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AssignUserRole extends Command
{
    protected $signature = 'users:assign-role {email : E-mailadres van de gebruiker} {role : user, medewerker of admin}';

    protected $description = 'Wijs lokaal een rol toe aan een bestaande gebruiker.';

    public function handle(): int
    {
        $role = (string) $this->argument('role');
        $allowedRoles = [User::ROLE_USER, User::ROLE_MEDEWERKER, User::ROLE_ADMIN];

        if (! in_array($role, $allowedRoles, true)) {
            $this->error('Ongeldige rol. Kies user, medewerker of admin.');

            return self::FAILURE;
        }

        $user = User::where('email', (string) $this->argument('email'))->first();

        if (! $user) {
            $this->error('Geen gebruiker met dit e-mailadres gevonden.');

            return self::FAILURE;
        }

        $user->forceFill(['role' => $role])->save();
        $this->info("Rol van {$user->email} ingesteld op {$role}.");

        return self::SUCCESS;
    }
}
