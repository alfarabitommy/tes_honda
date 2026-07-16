<?php

namespace App\Http\Controllers;

use App\Models\MasterMekanik;
use App\Http\Requests\StoreMasterMekanikRequest;
use Illuminate\Http\Request;

class MasterMekanikController extends Controller
{
    public function index()
    {
        return view('master-mekanik.index');
    }

    public function data()
    {
        $mekaniks = MasterMekanik::orderBy('KodeMekanik')->get();

        return response()->json([
            'data' => $mekaniks,
        ]);
    }

    public function store(StoreMasterMekanikRequest $request)
    {
        $mekanik = MasterMekanik::create($request->validated());

        return response()->json([
            'message' => 'Data mekanik berhasil ditambahkan.',
            'data'    => $mekanik,
        ], 201);
    }

    public function update(StoreMasterMekanikRequest $request, $masterMekanik)
    {
        $mekanik = MasterMekanik::findOrFail($masterMekanik);
        $mekanik->update($request->validated());

        return response()->json([
            'message' => 'Data mekanik berhasil diperbarui.',
            'data'    => $mekanik,
        ]);
    }

    public function destroy($masterMekanik)
    {
        MasterMekanik::findOrFail($masterMekanik)->delete();

        return response()->json([
            'message' => 'Data mekanik berhasil dihapus.',
        ]);
    }
}
