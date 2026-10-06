<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class BuatUser extends Command
{
    protected $signature = 'user:buat {email} {role : admin|logistik|finance|viewer} {--name= : Nama tampilan}';
    protected $description = 'Buat atau perbarui user (password diminta lewat prompt)';

    public function handle(): int
    {
        $role = $this->argument('role');
        if (!in_array($role, ['admin', 'logistik', 'finance', 'viewer'], true)) {
            $this->error('Role harus salah satu: admin, logistik, finance, viewer.');
            return 1;
        }

        $password = $this->secret('Password (min. 8 karakter)');
        if (strlen((string) $password) < 8) {
            $this->error('Password terlalu pendek.');
            return 1;
        }

        $user = User::firstOrNew(['email' => $this->argument('email')]);
        $user->forceFill([
            'name'     => $this->option('name') ?: ($user->name ?: $this->argument('email')),
            'role'     => $role,
            'password' => Hash::make($password),
        ])->save();

        $this->info("User {$user->email} disimpan dengan role {$role}.");
        return 0;
    }
}
