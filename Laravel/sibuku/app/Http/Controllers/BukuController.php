<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanBukuRequest;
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
        'stok_habis' => ['nullable', 'string', 'in:0,1'],
    ]);

    $q = trim($filter['q'] ?? '');
    $kategori = $filter['kategori'] ?? '';
    $stok_habis = $filter['stok_habis'] ?? '';

    $buku = Buku::query()
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($pencarian) use ($q) {
                $pencarian->where('judul', 'like', '%'.$q.'%')
                    ->orWhere('kode', 'like', '%'.$q.'%')
                    ->orWhere('penulis', 'like', '%'.$q.'%');
            });
        })
        ->when($kategori !== '', function ($query) use ($kategori) {
            $query->where('kategori', $kategori);
        })
        ->when($stok_habis !== '', function ($query) use ($stok_habis) {
            if ($stok_habis === '1') {
                $query->where('stok', 0);
            } else {
                $query->where('stok', '>', 0);
            }
        })
        ->orderBy('judul')
        ->orderBy('id')
        ->paginate(3)
        ->withQueryString();

    return view('buku.index', compact(
        'buku',
        'q',
        'kategori',
        'stok_habis'
    ));
}

    public function create()
    {
        return view('buku.create', ['buku' => new Buku()]);
    }

    public function store(SimpanBukuRequest $request)
    {
        Buku::create($request->validated());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(SimpanBukuRequest $request, Buku $buku)
    {
        $buku->update($request->validated());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}