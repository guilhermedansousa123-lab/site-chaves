<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminToken;
use App\Models\Funcionario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFuncionarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_web_admins_can_search_and_view_registered_people(): void
    {
        $funcionario = Funcionario::factory()->create(['nome' => 'Ana Silva']);

        $this->get(route('admin.funcionarios.index'))->assertRedirectToRoute('login');

        $this->actingAs(User::factory()->create())
            ->get(route('admin.funcionarios.index'))
            ->assertForbidden();

        $admin = User::factory()->create();
        Admin::create(['user_id' => $admin->id]);

        $this->actingAs($admin)
            ->get(route('admin.funcionarios.index', ['search' => 'Ana']))
            ->assertOk()
            ->assertSee('Pessoas cadastradas')
            ->assertSee('Ana Silva')
            ->assertSee($funcionario->email)
            ->assertSee($funcionario->cargo)
            ->assertSee('images/person-placeholder.svg');

        $this->actingAs($admin)
            ->get(route('admin.funcionarios.index', ['search' => 'inexistente']))
            ->assertOk()
            ->assertSee('Nenhuma pessoa encontrada');
    }

    public function test_employee_api_requires_admin_token_and_allows_registration_without_photo(): void
    {
        $this->getJson('/api/funcionarios')->assertUnauthorized();

        $token = $this->authenticateAdminToken();
        $this->withToken($token)->postJson('/api/funcionarios', [
            'nome' => 'João Silva',
            'email' => 'joao@example.com',
            'senha' => 'senha-segura',
            'cargo' => 'Técnico',
        ])->assertCreated()->assertJsonPath('foto_url', null);

        $this->assertDatabaseHas('funcionarios', [
            'email' => 'joao@example.com',
            'foto_path' => null,
        ]);
    }

    public function test_admin_can_upload_replace_and_view_private_photo(): void
    {
        Storage::fake('local');
        $token = $this->authenticateAdminToken();

        $created = $this->withToken($token)->post('/api/funcionarios', [
            'nome' => 'Foto Teste',
            'email' => 'foto@example.com',
            'senha' => 'senha-segura',
            'cargo' => 'Técnico',
            'foto' => UploadedFile::fake()->image('pessoa.jpg'),
        ])->assertCreated()->assertJsonPath('foto_url', route('funcionarios.photo', Funcionario::query()->where('email', 'foto@example.com')->firstOrFail()));

        $pessoa = Funcionario::query()->where('email', 'foto@example.com')->firstOrFail();
        $fotoAntiga = $pessoa->foto_path;
        Storage::disk('local')->assertExists($fotoAntiga);
        $created->assertJsonMissingPath('foto_path');

        $this->withToken($token)
            ->get(route('funcionarios.photo', $pessoa))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->withToken($token)->post('/api/funcionarios/'.$pessoa->id, [
            '_method' => 'PUT',
            'nome' => $pessoa->nome,
            'email' => $pessoa->email,
            'cargo' => $pessoa->cargo,
            'foto' => UploadedFile::fake()->image('nova.png'),
        ])->assertOk();

        $fotoNova = $pessoa->fresh()->foto_path;
        $this->assertNotSame($fotoAntiga, $fotoNova);
        Storage::disk('local')->assertMissing($fotoAntiga);
        Storage::disk('local')->assertExists($fotoNova);
    }

    public function test_admin_web_form_can_register_a_person_with_a_photo(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();
        Admin::create(['user_id' => $admin->id]);

        $this->actingAs($admin)
            ->get(route('admin.funcionarios.create'))
            ->assertOk()
            ->assertSee('type="file"', false)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->actingAs($admin)->post(route('admin.funcionarios.store'), [
            'nome' => 'Pessoa da Web',
            'email' => 'web@example.com',
            'senha' => 'senha-segura',
            'cargo' => 'Assistente',
            'foto' => UploadedFile::fake()->image('pessoa.webp'),
        ])->assertRedirect(route('admin.funcionarios.index'));

        $funcionario = Funcionario::query()->where('email', 'web@example.com')->firstOrFail();
        Storage::disk('local')->assertExists($funcionario->foto_path);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.funcionarios.create'))
            ->assertForbidden();
    }

    public function test_web_admin_can_view_a_private_photo_but_a_guest_cannot(): void
    {
        Storage::fake('local');
        $funcionario = Funcionario::factory()->create();
        $funcionario->update([
            'foto_path' => UploadedFile::fake()->image('restrita.png')->store('funcionarios/'.$funcionario->id, 'local'),
        ]);
        $admin = User::factory()->create();
        Admin::create(['user_id' => $admin->id]);

        $this->get(route('admin.funcionarios.photo', $funcionario))->assertRedirectToRoute('login');

        $this->actingAs($admin)
            ->get(route('admin.funcionarios.photo', $funcionario))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_regular_api_user_cannot_view_or_download_employee_photos(): void
    {
        $funcionario = Funcionario::factory()->create();

        $this->get(route('funcionarios.photo', $funcionario))->assertUnauthorized();

        $regularUser = User::factory()->create();
        $plainToken = 'regular-user-token';
        AdminToken::create([
            'user_id' => $regularUser->id,
            'token' => hash('sha256', $plainToken),
            'expires_at' => now()->addDay(),
        ]);

        $this->withToken($plainToken)->get(route('funcionarios.photo', $funcionario))->assertForbidden();
    }

    public function test_invalid_photo_format_is_rejected(): void
    {
        Storage::fake('local');
        $token = $this->authenticateAdminToken();

        $this->withToken($token)->post('/api/funcionarios', [
            'nome' => 'Arquivo Inválido',
            'email' => 'invalido@example.com',
            'senha' => 'senha-segura',
            'cargo' => 'Técnico',
            'foto' => UploadedFile::fake()->createWithContent('arquivo.txt', 'não é uma imagem'),
        ])->assertUnprocessable()->assertJsonValidationErrors('foto');
    }

    public function test_photo_over_two_megabytes_is_rejected(): void
    {
        Storage::fake('local');
        $token = $this->authenticateAdminToken();

        $this->withToken($token)->post('/api/funcionarios', [
            'nome' => 'Foto Grande',
            'email' => 'grande@example.com',
            'senha' => 'senha-segura',
            'cargo' => 'Técnico',
            'foto' => UploadedFile::fake()->image('grande.jpg')->size(2049),
        ])->assertUnprocessable()->assertJsonValidationErrors('foto');

        $this->assertDatabaseMissing('funcionarios', ['email' => 'grande@example.com']);
    }

    public function test_deleting_person_does_not_remove_files_outside_owned_photo_folder(): void
    {
        Storage::fake('local');
        $owner = Funcionario::factory()->create();
        Storage::disk('local')->put('funcionarios/'.$owner->id.'/keep.png', 'arquivo de outra pessoa');
        $funcionario = Funcionario::factory()->create(['foto_path' => 'funcionarios/'.$owner->id.'/keep.png']);
        $token = $this->authenticateAdminToken();

        $this->withToken($token)->deleteJson('/api/funcionarios/'.$funcionario->id)->assertNoContent();

        Storage::disk('local')->assertExists('funcionarios/'.$owner->id.'/keep.png');
    }

    private function authenticateAdminToken(): string
    {
        $admin = User::factory()->create();
        Admin::create(['user_id' => $admin->id]);

        $plainToken = 'admin-token';
        AdminToken::create([
            'user_id' => $admin->id,
            'token' => hash('sha256', $plainToken),
            'expires_at' => now()->addDay(),
        ]);

        return $plainToken;
    }
}
