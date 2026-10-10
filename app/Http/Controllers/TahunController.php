<?php

namespace App\Http\Controllers;

use App\Models\Tahun;
use Illuminate\Http\Request;

class TahunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Tahun::orderByDesc('nama')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'digits:4', 'unique:tahun,nama'],
        ]);

        return response()->json(Tahun::create($data), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tahun $tahun)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tahun $tahun)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Tahun::findOrFail($id)->delete();

        return response()->json(['message' => 'Tahun dihapus']);
    }
}
