<?php

namespace App\Http\Controllers;

use App\Models\HistoryMobil;
use Illuminate\Http\Request;

class HistoryMobilController extends Controller
{
    // Ambil Data (Read)
    public function index()
    {
        $history = HistoryMobil::orderBy('tanggal', 'desc')->get();
        return response()->json($history);
    }

    // Simpan Data (Create)
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nopol' => 'required',
            'asal' => 'required',
            'tujuan' => 'required',
            'sumber_uang_jalan' => 'required'
            
        ]);

        $history = HistoryMobil::create($request->all());
        return response()->json(['message' => 'Data berhasil disimpan', 'data' => $history]);
    }

    // Edit Data (Update)
    public function update(Request $request, $id)
    {
        $history = HistoryMobil::findOrFail($id);
        
        $request->validate([
            'tanggal' => 'required|date',
            'nopol' => 'required',
            'asal' => 'required',
            'tujuan' => 'required',
            'sumber_uang_jalan' => 'required'
        ]);

        $history->update($request->all());
        return response()->json(['message' => 'Data berhasil diperbarui', 'data' => $history]);
    }

    // Hapus Data (Delete)
    public function destroy($id)
    {
        $history = HistoryMobil::findOrFail($id);
        $history->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}