<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:grant {email}')]
#[Description('Concede acesso administrativo a uma conta existente.')]
class GrantAdminAccess extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Não existe uma conta com esse e-mail. Crie a conta primeiro pela página de cadastro.');

            return self::FAILURE;
        }

        Admin::query()->firstOrCreate(['user_id' => $user->id]);

        $this->info("Acesso de administrador concedido para {$user->email}.");

        return self::SUCCESS;
    }
}
