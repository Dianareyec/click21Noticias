<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'click21:admin';

    protected $description = 'Crear o actualizar el acceso al panel editorial de Click 21.';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nombre del editor', 'Redacción Click 21'));
        $email = strtolower(trim((string) $this->ask('Correo electrónico')));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Escribe un nombre y un correo electrónico válido.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Contraseña (mínimo 12 caracteres)');
        $confirmation = (string) $this->secret('Confirma la contraseña');

        if (mb_strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->components->error('La contraseña debe tener al menos 12 caracteres y ambas entradas deben coincidir.');

            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($password), 'role' => 'admin'],
        );

        $this->components->info("Acceso editorial listo para {$email}.");

        return self::SUCCESS;
    }
}
