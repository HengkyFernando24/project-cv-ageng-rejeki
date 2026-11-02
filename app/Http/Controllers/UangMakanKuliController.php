<?php

namespace App\Http\Controllers; // Hapus \Api jika file Anda tidak ada di folder Api

use App\Http\Controllers\Controller;
use App\Models\UangMakanKuli;
use Illuminate\Http\Request;

class UangMakanKuliController extends Controller
{
    // Mengambil semua data uang makan
    public function index()
    {
        // PERBAIKAN: Hapus ->with('kuli') karena tabel sudah berdiri sendiri
        $data = UangMakanKuli::orderBy('tanggal', 'desc')->get();
        return response()->json($data);
    }

    // Menyimpan data uang makan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kuli' => 'required|string|max:255', // PERBAIKAN: Menggunakan nama_kuli berupa teks
            'tanggal' => 'required|date',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string'
        ]);

        $uangMakan = UangMakanKuli::create($validated);

        return response()->json([
            'message' => 'Data catering berhasil ditambahkan',
            'data' => $uangMakan
        ], 201);
    }

    // Menghapus data
    public function destroy($id)
    {
        $uangMakan = UangMakanKuli::findOrFail($id);
        $uangMakan->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_kuli'  => 'required|string',
            'tanggal'    => 'required|date',
            'nominal'    => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $uangMakan = UangMakanKuli::findOrFail($id);
        $uangMakan->update($data);

        return response()->json($uangMakan);
    }
}