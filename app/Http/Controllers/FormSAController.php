<?php

namespace App\Http\Controllers;

use App\Models\FormServiceAdvisor;
use App\Models\MasterCustomer;
use App\Models\MasterMekanik;
use App\Services\IdGeneratorService;
use App\Services\WorkOrderService;
use Illuminate\Http\Request;

class FormSAController extends Controller
{
    public function __construct(
        protected IdGeneratorService $idGenerator,
        protected WorkOrderService $workOrderService
    ) {}

    public function index()
    {
        $forms = FormServiceAdvisor::with('customer')->orderBy('WaktuFormSA', 'desc')->get();
        return view('form-sa.index', compact('forms'));
    }

    public function create()
    {
        $customers = MasterCustomer::orderBy('NamaCustomer')->get();
        $idPreview = $this->idGenerator->generateFormSAId();
        return view('form-sa.create', compact('customers', 'idPreview'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'IDCustomer'       => 'required|exists:master_customers,id',
            'KeluhanKonsumen'  => 'required|string',
            'NoPlat'           => 'required|string',
        ]);

        FormServiceAdvisor::create([
            'IDFormSA'         => $this->idGenerator->generateFormSAId(),
            'IDCustomer'       => $validated['IDCustomer'],
            'WaktuFormSA'      => now(),
            'KeluhanKonsumen'  => $validated['KeluhanKonsumen'],
            'NoPlat'           => $validated['NoPlat'],
        ]);

        return redirect()->route('form-sa.index')
            ->with('success', 'Form Service Advisor berhasil dibuat.');
    }

    public function generateWO($id, Request $request)
    {
        $request->validate([
            'IDMekanik' => 'required|exists:master_mekaniks,id',
        ]);

        $formSA = FormServiceAdvisor::findOrFail($id);
        $wo = $this->workOrderService->generateWOFromSA($formSA, $request->IDMekanik);

        return response()->json([
            'success'      => true,
            'IDWO'         => $wo->IDWO,
            'redirect_url' => route('work-order.show', $wo->IDWO),
        ]);
    }
}
