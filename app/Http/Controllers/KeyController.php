<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKeyRequest;
use App\Http\Requests\UpdateKeyRequest;
use App\Models\Chave;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KeyController extends Controller
{
    public function index(): View
    {
        $keys = Chave::query()
            ->withCount(['emprestimos as active_loans_count' => fn ($query) => $query->whereNull('returned_at')])
            ->when(request('search'), fn ($query, $search) => $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('place', 'like', "%{$search}%")))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('keys.index', compact('keys'));
    }

    public function create(): View
    {
        return view('keys.form', ['key' => new Chave]);
    }

    public function store(StoreKeyRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $key = Chave::create($data);

        if ($request->hasFile('image')) {
            $key->update([
                'image_path' => $request->file('image')->store('keys/'.$key->id, 'local'),
            ]);
        }

        return redirect()->route('keys.index')->with('status', 'Chave cadastrada com sucesso.');
    }

    public function edit(Chave $key): View
    {
        return view('keys.form', compact('key'));
    }

    public function update(UpdateKeyRequest $request, Chave $key): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $oldImagePath = $key->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('keys/'.$key->id, 'local');
        }

        $key->update($data);

        if ($request->hasFile('image')) {
            $this->deleteOwnedImage($oldImagePath, $key->id);
        }

        return redirect()->route('keys.index')->with('status', 'Chave atualizada com sucesso.');
    }

    public function destroy(Chave $key): RedirectResponse
    {
        $imagePath = $key->image_path;

        try {
            $key->delete();
        } catch (QueryException) {
            return back()->with('error', 'A chave possui movimentacoes e nao pode ser excluida.');
        }

        $this->deleteOwnedImage($imagePath, $key->id);

        return redirect()->route('keys.index')->with('status', 'Chave excluida com sucesso.');
    }

    private function deleteOwnedImage(?string $path, int $keyId): void
    {
        if ($path !== null && Str::startsWith($path, 'keys/'.$keyId.'/') && ! Str::contains($path, ['..', '\\'])) {
            Storage::disk('local')->delete($path);
        }
    }
}
