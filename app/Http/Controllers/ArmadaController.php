<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    // Mengambil semua data armada (Read)
    public function index()
    {
        // Mengambil data dan diurutkan dari yang terbaru
        $armadas = Armada::orderBy('created_at', 'desc')->get();
        return response()->json($armadas);
    }

    // Menyimpan data armada baru (Create)
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'plat_nomor' => 'required|unique:armadas,plat_nomor',
            'nama_armada' => 'required',
            'nama_sopir' => 'required'
        ]);

        // Simpan ke database
        $armada = Armada::create([
            'plat_nomor' => $request->plat_nomor,
            'nama_armada' => $request->nama_armada,
            'nama_sopir' => $request->nama_sopir,
        ]);

        return response()->json(['message' => 'Data berhasil disimpan', 'data' => $armada]);
    }

    // Memperbarui data armada (Update)
    public function update(Request $request, $id)
    {
        $armada = Armada::findOrFail($id);

        $request->validate([
            'plat_nomor' => 'required|unique:armadas,plat_nomor,' . $id,
            'nama_armada' => 'required',
            'nama_sopir' => 'required'
        ]);

        // Update database
        $armada->update([
            'plat_nomor' => $request->plat_nomor,
            'nama_armada' => $request->nama_armada,
            'nama_sopir' => $request->nama_sopir,
        ]);

        return response()->json(['message' => 'Data berhasil diperbarui', 'data' => $armada]);
    }

    // Menghapus data armada (Delete)
    public function destroy($id)
    {
        $armada = Armada::findOrFail($id);
        $armada->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}