<?php

namespace App\Http\Controllers;

use App\Models\MasterJasa;
use App\Models\MasterMekanik;
use App\Models\MasterPart;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function __construct(
        protected WorkOrderService $workOrderService
    ) {}

    public function index()
    {
        $orders = WorkOrder::with('mekanik', 'formSA.customer')
            ->orderBy('WaktuWO', 'desc')
            ->get();
        return view('work-order.index', compact('orders'));
    }

    public function show($id)
    {
        $wo = WorkOrder::with([
            'mekanik', 'formSA.customer',
            'details', 'notaJasa',
            'notaParts.details.part',
        ])->findOrFail($id);

        $jasas = MasterJasa::orderBy('Keterangan')->get();
        $parts = MasterPart::where('QtyStock', '>', 0)->orderBy('NamaPart')->get();
        $mekaniks = MasterMekanik::orderBy('NamaMekanik')->get();

        return view('work-order.show', compact('wo', 'jasas', 'parts', 'mekaniks'));
    }

    public function addJasa($id, Request $request)
    {
        $validated = $request->validate([
            'Deskripsi'  => 'required|string',
            'Biaya'      => 'required|integer|min:1',
            'IDMekanik'  => 'required|exists:master_mekaniks,id',
            'TipeUnit'   => 'required|string',
        ]);

        $wo = WorkOrder::findOrFail($id);
        $detail = $this->workOrderService->addJasa($wo, $validated);

        return response()->json([
            'message' => 'Jasa berhasil ditambahkan.',
            'detail'  => $detail->load('workOrder'),
            'wo'      => $wo->fresh(['details', 'notaJasa']),
        ]);
    }

    public function addPart($id, Request $request)
    {
        $validated = $request->validate([
            'PartNumber'  => 'required|exists:master_parts,PartNumber',
            'Qty'         => 'required|integer|min:1',
            'Deskripsi'   => 'required|string',
        ]);

        $part = MasterPart::find($validated['PartNumber']);
        $validated['Harga'] = $part->Harga;

        $wo = WorkOrder::findOrFail($id);
        $detail = $this->workOrderService->addPart($wo, $validated);

        return response()->json([
            'message' => 'Part berhasil ditambahkan.',
            'detail'  => $detail,
            'wo'      => $wo->fresh(['details', 'notaParts.details']),
        ]);
    }

    public function complete($id)
    {
        $wo = WorkOrder::findOrFail($id);

        if ($wo->StatusWO === 'Selesai') {
            return response()->json(['message' => 'Work Order sudah Selesai.'], 400);
        }

        $this->workOrderService->completeWO($wo);

        return response()->json([
            'message' => 'Work Order ' . $wo->IDWO . ' telah diselesaikan.',
            'wo'      => $wo->fresh(),
        ]);
    }
}
