<?php
namespace App\Http\Controllers;
use App\Models\Muatan;
use Illuminate\Http\Request;

class MuatanController extends Controller
{
    public function index() { 
        return response()->json(Muatan::orderBy('nama')->get()); 
    }
    
    public function store(Request $request) {
        $request->validate(['nama' => 'required|string']);
        return response()->json(Muatan::create($request->all()));
    }

    /**
     * Display the specified resource.
     */
    public function show(Muatan $muatan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        $muatan = Muatan::findOrFail($id);
        $muatan->update(['nama' => $request->nama]);
        return response()->json($muatan);
    }

    public function destroy($id) {
        Muatan::destroy($id);
        return response()->json(['message' => 'Dihapus']);
    }
}
