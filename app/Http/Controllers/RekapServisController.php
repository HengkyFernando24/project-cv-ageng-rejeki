<?php

namespace App\Http\Controllers;

use App\Models\RekapServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class RekapServisController extends Controller
{
    public function index(Request $request)
    {
        $query = RekapServis::query();

        if ($request->filled('plat')) {
            $query->whereRaw('LOWER(TRIM(nopol)) = ?', [mb_strtolower(trim($request->query('plat')))]);
        }

        return response()->json($query->orderBy('tanggal')->orderBy('id')->get());
    }

    public function show($id)
    {
        return response()->json(RekapServis::findOrFail($id));
    }

    public function store(Request $request)
    {
        $servis = RekapServis::create($this->dataValid($request));
        return response()->json($servis, 201);
    }

    public function update(Request $request, $id)
    {
        $servis = RekapServis::findOrFail($id);
        $servis->update($this->dataValid($request));
        return response()->json($servis->fresh());
    }

    public function destroy($id)
    {
        RekapServis::findOrFail($id)->delete();
        return response()->json(['message' => 'Data servis berhasil dihapus']);
    }

    private function dataValid(Request $request): array
    {
        $data = $request->validate([
            'nopol'        => 'required|string|max:20',
            'tanggal'      => 'required|date',
            'nama_sopir'   => 'nullable|string|max:100',
            'deskripsi'    => 'required|string|max:1000',
            'kategori'     => 'required|string|max:100',
            'harga_barang' => 'nullable|integer|min:0',
            'tarif_jasa'   => 'nullable|integer|min:0',
            'keterangan'   => 'nullable|string|max:255',
        ]);
   
        $data['nopol']        = trim($data['nopol']);
        $data['harga_barang'] = (int) ($data['harga_barang'] ?? 0);
        $data['tarif_jasa']   = (int) ($data['tarif_jasa'] ?? 0);
        $data['total']        = $data['harga_barang'] + $data['tarif_jasa'];

        if ($data['total'] <= 0) {
            throw ValidationException::withMessages([
                'harga_barang' => 'Isi harga barang atau tarif jasa (total harus lebih dari 0).',
            ]);
        }

        $sopir = trim((string) ($data['nama_sopir'] ?? ''));
        if ($sopir === '') {
            $sopir = (string) $this->sopirTetap($data['nopol']);
        }
        $data['nama_sopir'] = $sopir;

        return $data;
    }

    private function sopirTetap(string $nopol): ?string
    {
        if (! Schema::hasTable('armadas')) {
            return null;
        }

        return DB::table('armadas')
            ->whereRaw('LOWER(TRIM(plat_nomor)) = ?', [mb_strtolower($nopol)])
            ->value('nama_sopir');
    }
}