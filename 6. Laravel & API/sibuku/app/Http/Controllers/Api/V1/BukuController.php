<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SimpanBukuRequest;
use App\Http\Resources\BukuResource;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', Rule::in(Buku::KATEGORI)],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $q = trim($filter['q'] ?? '');
        $kategori = $filter['kategori'] ?? '';

        $buku = Buku::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($pencarian) use ($q) {
                    $pencarian->where('judul', 'like', '%'.$q.'%')
                        ->orWhere('kode', 'like', '%'.$q.'%')
                        ->orWhere('penulis', 'like', '%'.$q.'%');
                });
            })
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('judul')->orderBy('id')
            ->paginate((int) ($filter['per_page'] ?? 5))->withQueryString();

        return BukuResource::collection($buku);
    }

    public function show(Buku $buku)
    {
        return new BukuResource($buku);
    }

    public function store(SimpanBukuRequest $request)
    {
        $buku = Buku::create($request->validated());

        return (new BukuResource($buku))
            ->additional(['message' => 'Buku berhasil ditambahkan.'])
            ->response()->setStatusCode(201)
            ->header('Location', route('api.v1.buku.show', $buku));
    }

    public function update(SimpanBukuRequest $request, Buku $buku)
    {
        $buku->update($request->validated());

        return (new BukuResource($buku->refresh()))
            ->additional(['message' => 'Buku berhasil diperbarui.']);
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return response()->noContent();
    }
}