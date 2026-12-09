<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Funcionario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicFuncionarioRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_login_and_saves_photo_without_exposing_the_admin_list(): void
    {
        Storage::fake('local');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Cadastrar pessoa com foto');

        $this->get(route('funcionarios.public.create'))
            ->assertOk()
            ->assertSee('Cadastrar pessoa')
            ->assertSee('type="file"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);

        $this->post(route('funcionarios.public.store'), [
            'nome' => 'Pessoa inscrita',
            'email' => 'pessoa@example.com',
            'cargo' => 'Visitante',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
            'foto' => UploadedFile::fake()->image('pessoa.webp'),
        ])->assertRedirectToRoute('login');

        $funcionario = Funcionario::query()->where('email', 'pessoa@example.com')->firstOrFail();
        Storage::disk('local')->assertExists($funcionario->foto_path);
        $user = User::query()->where('email', 'pessoa@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('senha-segura-123', $user->password));

        $this->post(route('login.store'), [
            'email' => 'pessoa@example.com',
            'password' => 'senha-segura-123',
        ])->assertRedirectToRoute('dashboard');

        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('funcionarios.own-photo'), false);
        $this->get(route('funcionarios.own-photo'))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp');
        $this->get(route('admin.funcionarios.index'))->assertForbidden();
    }

    public function test_registration_rejects_an_existing_email_with_a_clear_message(): void
    {
        Funcionario::factory()->create(['email' => 'pessoa@example.com']);

        $this->from(route('funcionarios.public.create'))
            ->post(route('funcionarios.public.store'), [
                'nome' => 'Outra Pessoa',
                'email' => 'pessoa@example.com',
                'cargo' => 'Visitante',
            ])
            ->assertSessionHasErrors([
                'email' => 'Este e-mail já está cadastrado. Use outro e-mail para criar uma nova conta.',
            ]);

        $this->assertDatabaseCount('funcionarios', 1);
    }

    public function test_registration_rejects_password_confirmation_that_does_not_match(): void
    {
        $this->from(route('funcionarios.public.create'))
            ->post(route('funcionarios.public.store'), [
                'nome' => 'Pessoa inscrita',
                'email' => 'pessoa@example.com',
                'cargo' => 'Visitante',
                'password' => 'senha-segura-123',
                'password_confirmation' => 'senha-diferente-123',
            ])
            ->assertSessionHasErrors([
                'password' => 'A confirmação da senha não confere.',
            ]);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('funcionarios', 0);
    }

    public function test_existing_account_can_be_granted_admin_access_and_open_people_list(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com']);
        $funcionario = Funcionario::factory()->create(['nome' => 'Pessoa administrada']);

        $this->artisan('admin:grant', ['email' => $user->email])
            ->expectsOutputToContain('Acesso de administrador concedido')
            ->assertExitCode(0);

        $this->assertDatabaseHas('admins', ['user_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('admin.funcionarios.index'))
            ->assertOk()
            ->assertSee($funcionario->nome);
    }

    public function test_admin_login_authenticates_the_account_and_opens_the_admin_list(): void
    {
        $user = User::factory()->create(['password' => 'senha-segura']);
        Admin::create(['user_id' => $user->id]);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Acesso do administrador');

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'senha-segura',
        ])->assertRedirectToRoute('admin.funcionarios.index');

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.funcionarios.index'))->assertOk();
    }

    public function test_admin_access_command_rejects_an_email_without_an_account(): void
    {
        $this->artisan('admin:grant', ['email' => 'missing@example.com'])
            ->expectsOutputToContain('Não existe uma conta com esse e-mail')
            ->assertExitCode(1);

        $this->assertDatabaseCount('admins', 0);
    }
}
