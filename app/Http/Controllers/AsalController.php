<?php
namespace App\Http\Controllers;
use App\Models\Asal;
use Illuminate\Http\Request;

class AsalController extends Controller {
    public function index() { return response()->json(Asal::orderBy('nama')->get()); }
    public function store(Request $request) {
        $request->validate(['nama' => 'required|string']);
        return response()->json(Asal::create($request->all()));
    }

    /**
     * Display the specified resource.
     */
    public function show(Asal $asal)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        $asal = Asal::findOrFail($id);
        $asal->update(['nama' => $request->nama]);
        return response()->json($asal);
    }
    public function destroy($id) {
        Asal::destroy($id);
        return response()->json(['message' => 'Dihapus']);
    }
}
