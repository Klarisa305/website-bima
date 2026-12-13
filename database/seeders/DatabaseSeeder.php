<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CmsSeeder::class);

        $name = trim((string) config('app.admin.name'));
        $email = strtolower(trim((string) config('app.admin.email')));
        $password = (string) config('app.admin.password');

        if ($name === '' || $email === '' || $password === '') {
            throw new InvalidArgumentException(
                'Set ADMIN_NAME, ADMIN_EMAIL, and ADMIN_PASSWORD before running the seeder.',
            );
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('ADMIN_EMAIL must contain a valid email address.');
        }

        if (strlen($password) < 12) {
            throw new InvalidArgumentException('ADMIN_PASSWORD must contain at least 12 characters.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'email_verified_at' => now(),
                'is_admin' => true,
            ],
        );
    }
}
