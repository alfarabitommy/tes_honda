<?php

namespace App\Http\Controllers;

use App\Models\MasterPart;
use App\Http\Requests\StoreMasterPartRequest;
use Illuminate\Http\Request;

class MasterPartController extends Controller
{
    public function index()
    {
        return view('master-part.index');
    }

    public function data()
    {
        $parts = MasterPart::orderBy('PartNumber')->get();

        return response()->json([
            'data' => $parts,
        ]);
    }

    public function store(StoreMasterPartRequest $request)
    {
        $part = MasterPart::create($request->validated());

        return response()->json([
            'message' => 'Data part berhasil ditambahkan.',
            'data'    => $part,
        ], 201);
    }

    public function update(StoreMasterPartRequest $request, $masterPart)
    {
        $part = MasterPart::findOrFail($masterPart);
        $part->update($request->validated());

        return response()->json([
            'message' => 'Data part berhasil diperbarui.',
            'data'    => $part,
        ]);
    }

    public function destroy($masterPart)
    {
        MasterPart::findOrFail($masterPart)->delete();

        return response()->json([
            'message' => 'Data part berhasil dihapus.',
        ]);
    }
}
