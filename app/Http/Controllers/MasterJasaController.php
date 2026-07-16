<?php

namespace App\Http\Controllers;

use App\Models\MasterJasa;
use App\Http\Requests\StoreMasterJasaRequest;
use Illuminate\Http\Request;

class MasterJasaController extends Controller
{
    public function index()
    {
        return view('master-jasa.index');
    }

    public function data()
    {
        $jasas = MasterJasa::orderBy('IDJob')->get();

        return response()->json([
            'data' => $jasas,
        ]);
    }

    public function store(StoreMasterJasaRequest $request)
    {
        $jasa = MasterJasa::create($request->validated());

        return response()->json([
            'message' => 'Data jasa berhasil ditambahkan.',
            'data'    => $jasa,
        ], 201);
    }

    public function update(StoreMasterJasaRequest $request, $masterJasa)
    {
        $jasa = MasterJasa::findOrFail($masterJasa);
        $jasa->update($request->validated());

        return response()->json([
            'message' => 'Data jasa berhasil diperbarui.',
            'data'    => $jasa,
        ]);
    }

    public function destroy($masterJasa)
    {
        MasterJasa::findOrFail($masterJasa)->delete();

        return response()->json([
            'message' => 'Data jasa berhasil dihapus.',
        ]);
    }
}
