<?php

namespace Tests\Feature;

use App\Models\Chave;
use App\Models\Emprestimo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KeyLoanWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_user_can_open_dashboard(): void
    {
        $this->get('/')->assertRedirectToRoute('login');

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertSee('Painel');
    }

    public function test_user_can_manage_keys_and_upload_replace_and_view_a_private_image(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());

        $this->get(route('keys.index'))->assertOk()->assertSee('Imagem');
        $this->get(route('keys.create'))
            ->assertOk()
            ->assertSee('type="file"', false)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->post(route('keys.store'), [
            'name' => 'Chave com foto',
            'place' => 'Sala 2',
            'image' => UploadedFile::fake()->image('chave.png'),
        ])->assertRedirect(route('keys.index'));

        $key = Chave::query()->where('name', 'Chave com foto')->firstOrFail();
        $oldImagePath = $key->image_path;
        Storage::disk('local')->assertExists($oldImagePath);

        $this->get(route('keys.index'))->assertOk()->assertSee(route('keys.image', $key), false);
        $this->get(route('keys.image', $key))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->put(route('keys.update', $key), [
            'name' => $key->name,
            'place' => $key->place,
            'image' => UploadedFile::fake()->image('chave-nova.webp'),
        ])->assertRedirect(route('keys.index'));

        $key->refresh();
        $this->assertNotSame($oldImagePath, $key->image_path);
        Storage::disk('local')->assertMissing($oldImagePath);
        Storage::disk('local')->assertExists($key->image_path);

        $this->delete(route('keys.destroy', $key))->assertRedirect(route('keys.index'));
        Storage::disk('local')->assertMissing($key->image_path);
    }

    public function test_key_images_must_be_supported_images_under_two_megabytes(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());

        $this->post(route('keys.store'), [
            'name' => 'Arquivo inválido',
            'place' => 'Recepção',
            'image' => UploadedFile::fake()->createWithContent('arquivo.txt', 'não é uma imagem'),
        ])->assertSessionHasErrors('image');

        $this->post(route('keys.store'), [
            'name' => 'Imagem grande',
            'place' => 'Recepção',
            'image' => UploadedFile::fake()->image('grande.jpg')->size(2049),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('keys', 0);
    }

    public function test_user_can_register_and_return_a_loan(): void
    {
        $this->actingAs(User::factory()->create());
        $key = Chave::query()->create(['name' => 'Chave de teste', 'place' => 'Sala 2']);

        $this->get(route('loans.create'))->assertOk()->assertSee('Registrar');
        $this->post(route('loans.store'), [
            'key_id' => $key->id,
            'person' => 'João Teste',
            'note' => 'Visita',
        ])->assertRedirectToRoute('loans.index');

        $loan = Emprestimo::query()->firstOrFail();
        $this->get(route('loans.index'))->assertOk()->assertSee('João Teste');
        $this->patch(route('loans.return', $loan))->assertRedirect();

        $this->assertNotNull($loan->fresh()->returned_at);
    }
}
