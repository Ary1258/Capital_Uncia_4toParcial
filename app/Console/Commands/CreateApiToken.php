<?php

namespace App\Console\Commands;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Console\Command;

class CreateApiToken extends Command
{
    protected $signature = 'api:token {email : Correo del usuario} {--name=postman : Nombre del token}';

    protected $description = 'Genera un token Bearer para consumir la API v1';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error("No existe un usuario con el correo {$this->argument('email')}.");

            return self::FAILURE;
        }

        $plain = ApiToken::issue($user, (string) $this->option('name'));

        $this->info('Token creado. Guárdalo ahora, no se volverá a mostrar:');
        $this->line($plain);

        return self::SUCCESS;
    }
}
