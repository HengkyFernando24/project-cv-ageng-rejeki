<?php

namespace App\Http\Controllers;

use App\Models\KategoriServis;
use App\Models\RekapServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KategoriServisController extends Controller
{
    public function index()
    {
        return response()->json(KategoriServis::orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $kategori = KategoriServis::create(['nama' => $this->namaValid($request)]);
        return response()->json($kategori, 201);
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriServis::findOrFail($id);
        $namaLama = $kategori->nama;
        $namaBaru = $this->namaValid($request, $kategori->id);

        DB::transaction(function () use ($kategori, $namaLama, $namaBaru) {
            $kategori->update(['nama' => $namaBaru]);
            RekapServis::where('kategori', $namaLama)->update(['kategori' => $namaBaru]);
        });

        return response()->json($kategori->fresh());
    }

    public function destroy($id)
    {
        KategoriServis::findOrFail($id)->delete();
        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }

    private function namaValid(Request $request, $ignoreId = null): string
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_servis', 'nama')->ignore($ignoreId)],
        ]);

        return trim($data['nama']);
    }
}