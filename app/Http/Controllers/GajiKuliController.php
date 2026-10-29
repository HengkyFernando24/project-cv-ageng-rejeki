<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GajiKuli;
use Illuminate\Http\Request;

class GajiKuliController extends Controller
{
    // Mengambil data dan mengelompokkan per tanggal -> per kuli
    public function index()
    {
        $data = GajiKuli::orderBy('tanggal', 'desc')->get()
            ->groupBy('tanggal')
            ->map(function ($pekerjaanHariIni) {
                return $pekerjaanHariIni->groupBy('nama_kuli')->map(function ($pekerjaanKuli) {
                    return [
                        'daftar_pekerjaan' => $pekerjaanKuli,
                        'total_upah' => $pekerjaanKuli->sum('total'),
                    ];
                });
            });

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kuli'  => 'required|string',
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string',
            'tonase'     => 'required|numeric',
            'tarif'      => 'required|numeric',
            'bon'        => 'nullable|numeric|min:0',
        ]);

        $validated['total'] = $validated['tonase'] * $validated['tarif'];
        $validated['bon']   = $validated['bon'] ?? 0;

        $gaji = GajiKuli::create($validated);

        return response()->json(['message' => 'Data gaji berhasil disimpan', 'data' => $gaji]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kuli'  => 'required|string',
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string',
            'tonase'     => 'required|numeric',
            'tarif'      => 'required|numeric',
            'bon'        => 'nullable|numeric|min:0',
        ]);

        $validated['total'] = $validated['tonase'] * $validated['tarif'];
        $validated['bon']   = $validated['bon'] ?? 0; // <-- baris yang tadi kurang

        $gaji = GajiKuli::findOrFail($id);
        $gaji->update($validated);

        return response()->json(['message' => 'Data gaji berhasil diperbarui', 'data' => $gaji]);
    }

    public function destroy($id)
    {
        GajiKuli::findOrFail($id)->delete();

        return response()->json(['message' => 'Data dihapus']);
    }
}