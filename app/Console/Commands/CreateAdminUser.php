<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create {--name=} {--email=}')]
#[Description('Buat administrator pertama dengan kata sandi yang dimasukkan secara aman')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        if (User::query()->where('is_admin', true)->exists()) {
            $this->error('Administrator sudah tersedia. Perintah ini hanya dapat membuat admin pertama.');

            return self::FAILURE;
        }

        $name = trim((string) ($this->option('name') ?: $this->ask('Nama admin')));
        $email = mb_strtolower(trim((string) ($this->option('email') ?: $this->ask('Email admin'))));
        $password = $this->secret('Password admin (minimal 12 karakter)');
        $passwordConfirmation = $this->secret('Ulangi password admin');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_admin' => true,
        ]);

        $this->info('Akun admin berhasil dibuat. Password tidak ditampilkan.');

        return self::SUCCESS;
    }
}
