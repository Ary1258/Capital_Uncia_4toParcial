<?php

namespace Database\Seeders;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Usuario administrador y token de demostración para la API.
 *
 * Idempotente: si el usuario ya existe no se cambia su contraseña, y el token
 * de demostración solo se crea una vez. Se ejecuta también al arrancar el
 * contenedor (ver docker/entrypoint.sh), después de las migraciones.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()
            ->where('username', 'Ary1258')
            ->orWhere('email', 'admin@capitaluncia.test')
            ->first();

        if ($user === null) {
            $user = User::query()->create([
                'name' => 'Ary1258',
                'username' => 'Ary1258',
                'email' => 'admin@capitaluncia.test',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        } else {
            $user->fill([
                'name' => 'Ary1258',
                'username' => 'Ary1258',
                'email' => 'admin@capitaluncia.test',
            ]);

            if ($user->email_verified_at === null) {
                $user->email_verified_at = now();
            }

            $user->save();
        }

        $demoToken = (string) config('app.demo_api_token', '');

        if ($demoToken !== '') {
            ApiToken::query()->firstOrCreate(
                ['token_hash' => ApiToken::hashToken($demoToken)],
                [
                    'user_id' => $user->getKey(),
                    'name' => 'Token de demostración (Postman)',
                    'expires_at' => null,
                ]
            );
        }
    }
}
