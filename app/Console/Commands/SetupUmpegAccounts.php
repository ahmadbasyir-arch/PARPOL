<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetupUmpegAccounts extends Command
{
    protected $signature = 'umpeg:setup-accounts';

    protected $description = 'Create the initial UMPEG admin accounts securely';

    public function handle(): int
    {
        $accounts = [
            [
                'email' => 'admin.ebmd@gmail.com',
                'name' => 'Admin UMPEG',
                'role' => 'umpeg_admin',
            ],
            [
                'email' => 'superadmin.emd@gmail.com',
                'name' => 'Super Admin UMPEG',
                'role' => 'umpeg_super_admin',
            ],
        ];

        foreach ($accounts as $account) {
            $existing = User::where('email', $account['email'])->first();

            if ($existing) {
                if ($existing->role !== $account['role']) {
                    $this->error("{$account['email']} sudah digunakan oleh akun dengan role berbeda.");

                    return self::FAILURE;
                }

                $this->info("Akun {$account['email']} sudah tersedia; tidak diubah.");

                continue;
            }

            $password = $this->secret("Buat password untuk {$account['email']}");
            $confirmation = $this->secret('Ulangi password');

            if (strlen($password) < 8) {
                $this->error('Password harus minimal 8 karakter.');

                return self::FAILURE;
            }

            if (! hash_equals($password, $confirmation)) {
                $this->error('Konfirmasi password tidak cocok.');

                return self::FAILURE;
            }

            User::create([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => $password,
                'role' => $account['role'],
            ]);

            $this->info("Akun {$account['email']} berhasil dibuat.");
        }

        return self::SUCCESS;
    }
}
