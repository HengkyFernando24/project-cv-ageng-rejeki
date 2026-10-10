<?php

namespace App\Http\Controllers;

use App\Models\RekapServis;
use Illuminate\Http\Request;

class RekapServisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        return response()->json(RekapServis::orderBy('tanggal', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nopol' => 'required|string',
            'tanggal' => 'required|date',
            'nama_supir' => 'required|string',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string',
            'harga_barang' => 'numeric',
            'tarif_jasa' => 'numeric',
            'total' => 'numeric',
        ]);

        $servis = RekapServis::create($data);
        return response()->json($servis, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(RekapServis $rekapServis)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $servis = RekapServis::findOrFail($id);
        $servis->update($request->all());
        return response()->json($servis);
    }

    public function destroy($id)
    {
        RekapServis::destroy($id);
        return response()->json(['message' => 'Data dihapus']);
    }
}
