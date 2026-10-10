<?php

namespace App\Http\Controllers;

use App\Models\Tujuan;
use Illuminate\Http\Request;

class TujuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() { return response()->json(Tujuan::orderBy('nama')->get()); }
    public function store(Request $request) {
        $request->validate(['nama' => 'required|string']);
        return response()->json(Tujuan::create($request->all()));
    }

    /**
     * Display the specified resource.
     */
    public function show(Tujuan $tujuan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        $tujuan = Tujuan::findOrFail($id);
        $tujuan->update(['nama' => $request->nama]);
        return response()->json($tujuan);
    }
    public function destroy($id) {
        Tujuan::destroy($id);
        return response()->json(['message' => 'Dihapus']);
    }
}
