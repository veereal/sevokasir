<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateSevokasiAdmin extends Command
{
    protected $signature = 'sevokasi:admin';
    protected $description = 'Membuat akun administrator SEVokasi secara interaktif';

    public function handle(): int
    {
        $name = $this->ask('Nama administrator');
        $name = trim((string) $name);
        $email = strtolower(trim((string) $this->ask('Email administrator')));

        if ($name === '') {
            $this->error('Nama administrator wajib diisi.');
            return self::FAILURE;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');
            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('Email tersebut sudah terdaftar.');
            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi (minimal 10 karakter)');
        if (strlen((string) $password) < 10 || ! preg_match('/[A-Za-z]/', (string) $password) || ! preg_match('/[0-9]/', (string) $password)) {
            $this->error('Kata sandi minimal 10 karakter dan harus mengandung huruf serta angka.');
            return self::FAILURE;
        }

        $confirm = $this->secret('Ulangi kata sandi');
        if ($password !== $confirm) {
            $this->error('Konfirmasi kata sandi tidak cocok.');
            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'role' => 'admin',
            'password' => Hash::make($password),
        ]);

        $this->info('Administrator berhasil dibuat. Silakan masuk melalui /masuk.');

        return self::SUCCESS;
    }
}
