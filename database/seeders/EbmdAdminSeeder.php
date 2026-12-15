<?php

namespace Database\Seeders;

use App\Models\EbmdAdmin;
use Illuminate\Database\Seeder;
use RuntimeException;

class EbmdAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('umpeg.admin.name');
        $email = config('umpeg.admin.email');
        $password = config('umpeg.admin.password');

        if (
            ! $name
            || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! $password
            || strlen($password) < 12
        ) {
            throw new RuntimeException(
                'Set UMPEG_ADMIN_NAME, UMPEG_ADMIN_EMAIL, and UMPEG_ADMIN_PASSWORD (at least 12 characters) in .env before seeding the EBMD admin.'
            );
        }

        EbmdAdmin::updateOrCreate(
            ['email' => strtolower($email)],
            ['name' => $name, 'password' => $password]
        );
    }
}
