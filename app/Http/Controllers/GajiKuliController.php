<?php

namespace App\Http\Controllers;

use App\Models\GajiKuli;
use Illuminate\Http\Request;

class GajiKuliController extends Controller
{
    // Induknya tanggal -> daftar pekerjaan di tanggal itu
    public function index()
    {
        $data = GajiKuli::orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get()
            ->groupBy(fn ($item) => $item->tanggal->format('Y-m-d'))
            ->map(fn ($pekerjaan) => [
                'daftar_pekerjaan' => $pekerjaan->values(),
                'total_harian'     => $pekerjaan->sum('total'),
            ]);

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ]);
    }

    public function store(Request $request)
{
    $validated = $this->validasi($request);
    $validated['total'] = $this->hitungTotal($validated);

    $gaji = GajiKuli::create($validated);

    return response()->json(['message' => 'Data berhasil disimpan', 'data' => $gaji]);
}

public function update(Request $request, $id)
{
    $validated = $this->validasi($request);
    $validated['total'] = $this->hitungTotal($validated);

    $gaji = GajiKuli::findOrFail($id);
    $gaji->update($validated);

    return response()->json(['message' => 'Data berhasil diperbarui', 'data' => $gaji]);
}

    public function destroy($id)
    {
        GajiKuli::findOrFail($id)->delete();

        return response()->json(['message' => 'Data dihapus']);
    }

    // Tonase kosong = upah tetap (total = tarif). Tonase terisi = tonase x tarif.
private function hitungTotal(array $v): float
{
    return $v['tonase'] === null
        ? round($v['tarif'], 2)
        : round($v['tonase'] * $v['tarif'], 2);
}

private function validasi(Request $request): array
{
    $data = $request->validate([
        'tanggal'    => 'required|date',
        'pekerjaan'  => 'required|string|max:255',
        'tonase'     => 'nullable|numeric|min:0',
        'tarif'      => 'required|numeric|min:0',
        'keterangan' => 'nullable|string|max:255',
    ]);

    // Pastikan key selalu ada supaya edit bisa mengosongkan tonase
    $data['tonase'] = $data['tonase'] ?? null;

    return $data;
}
}