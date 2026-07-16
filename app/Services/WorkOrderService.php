<?php

namespace App\Services;

use App\Models\DetailWorkOrder;
use App\Models\FormServiceAdvisor;
use App\Models\MasterPart;
use App\Models\NotaJasaBengkel;
use App\Models\NotaSukuCadangH3;
use App\Models\NotaSukuCadangSO;
use App\Models\WorkOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WorkOrderService
{
    public function __construct(
        protected IdGeneratorService $idGenerator
    ) {}

    /**
     * Generate WorkOrder from FormServiceAdvisor.
     */
    public function generateWOFromSA(FormServiceAdvisor $formSA, int $idMekanik): WorkOrder
    {
        return DB::transaction(function () use ($formSA, $idMekanik) {
            $wo = WorkOrder::create([
                'IDWO'       => $this->idGenerator->generateWOId(),
                'IDFormSA'   => $formSA->IDFormSA,
                'WaktuWO'    => now(),
                'StatusWO'   => 'Open',
                'IDMekanik'  => $idMekanik,
                'TotalBayarJasa' => 0,
                'TotalBayarPart' => 0,
                'TotalBayarKeseluruhan' => 0,
            ]);

            return $wo;
        });
    }

    /**
     * Add Jasa to WorkOrder: detail + nota_jasa_bengkels + update totals.
     *
     * @param array $data Keys: Deskripsi, Biaya, IDMekanik, TipeUnit
     */
    public function addJasa(WorkOrder $wo, array $data): DetailWorkOrder
    {
        return DB::transaction(function () use ($wo, $data) {
            $detail = DetailWorkOrder::create([
                'IDWO'             => $wo->IDWO,
                'JenisPenanganan'  => 'Jasa',
                'Biaya'            => $data['Biaya'],
                'Deskripsi'        => $data['Deskripsi'],
                'Qty'              => null,
            ]);

            NotaJasaBengkel::create([
                'IDNJB'     => $this->idGenerator->generateNJBId(),
                'IDWO'      => $wo->IDWO,
                'WaktuNJB'  => now(),
                'IDMekanik' => $data['IDMekanik'],
                'TipeUnit'  => $data['TipeUnit'],
            ]);

            $this->recalculateWOTotals($wo);

            return $detail;
        });
    }

    /**
     * Add Part to WorkOrder: detail + nota header/detail + stock mutation + totals.
     *
     * @param array $data Keys: PartNumber, Qty, Deskripsi, Harga
     */
    public function addPart(WorkOrder $wo, array $data): DetailWorkOrder
    {
        return DB::transaction(function () use ($wo, $data) {
            $part = MasterPart::where('PartNumber', $data['PartNumber'])
                ->lockForUpdate()
                ->firstOrFail();

            $biaya = $data['Harga'] * $data['Qty'];

            $detail = DetailWorkOrder::create([
                'IDWO'             => $wo->IDWO,
                'JenisPenanganan'  => 'Part',
                'Biaya'            => $biaya,
                'Deskripsi'        => $data['Deskripsi'] ?? $part->PartNumber,
                'Qty'              => $data['Qty'],
            ]);

            // Upsert nota_suku_cadang_s_o header (one per WO)
            $nsc = NotaSukuCadangSO::firstOrCreate(
                ['IDWO' => $wo->IDWO],
                [
                    'NoNSC'        => $this->idGenerator->generateNSCId(),
                    'TglNSC'       => now(),
                    'IDCustomer'   => $this->resolveCustomerId($wo),
                    'Amount'       => 0,
                    'DiskonPart'   => 0,
                    'TotalAmount'  => 0,
                ]
            );

            NotaSukuCadangH3::create([
                'NoNSC'      => $nsc->NoNSC,
                'PartNumber' => $data['PartNumber'],
                'Qty'        => $data['Qty'],
                'Harga'      => $data['Harga'],
                'JumlahBayar' => $biaya,
                'IDWO'       => $wo->IDWO,
            ]);

            // Stock mutation
            $part->decrement('QtyRFS', $data['Qty']);
            $part->increment('QtyBook', $data['Qty']);

            // Update NSC totals
            $nsc->increment('Amount', $biaya);
            $nsc->increment('TotalAmount', $biaya);

            $this->recalculateWOTotals($wo);

            return $detail;
        });
    }

    /**
     * Complete WorkOrder: finalize status + stock + sync API.
     */
    public function completeWO(WorkOrder $wo): void
    {
        DB::transaction(function () use ($wo) {
            $wo->update(['StatusWO' => 'Selesai']);

            // Finalize QtyBook → 0 (stock permanently consumed)
            $h3Records = NotaSukuCadangH3::where('IDWO', $wo->IDWO)->get();
            foreach ($h3Records as $h3) {
                MasterPart::where('PartNumber', $h3->PartNumber)
                    ->lockForUpdate()
                    ->decrement('QtyBook', $h3->Qty);
            }

            // Fire sync API
            $this->syncToPusat($wo);
        });
    }

    /**
     * Recalculate WO totals from detail records.
     */
    protected function recalculateWOTotals(WorkOrder $wo): void
    {
        $totals = DetailWorkOrder::where('IDWO', $wo->IDWO)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN JenisPenanganan = 'Jasa' THEN Biaya ELSE 0 END), 0) as total_jasa,
                COALESCE(SUM(CASE WHEN JenisPenanganan = 'Part' THEN Biaya ELSE 0 END), 0) as total_part
            ")
            ->first();

        $wo->update([
            'TotalBayarJasa'          => (int) $totals->total_jasa,
            'TotalBayarPart'          => (int) $totals->total_part,
            'TotalBayarKeseluruhan'   => (int) $totals->total_jasa + (int) $totals->total_part,
        ]);
    }

    /**
     * Resolve IDCustomer from Form Service Advisor linked to this WO.
     */
    protected function resolveCustomerId(WorkOrder $wo): int
    {
        return (int) FormServiceAdvisor::where('IDFormSA', $wo->IDFormSA)
            ->value('IDCustomer');
    }

    /**
     * Send WO data to pusat (DGI) API.
     */
    protected function syncToPusat(WorkOrder $wo): void
    {
        $wo->load('mekanik', 'formSA.customer', 'details', 'notaJasa', 'notaParts');

        $notaJasa  = $wo->notaJasa->first();
        $notaPart  = $wo->notaParts->first();
        $customer  = $wo->formSA?->customer;
        $mekanik   = $wo->mekanik;

        // Filter details by type
        $jasaDetails = $wo->details->where('JenisPenanganan', 'Jasa');
        $partDetails = $wo->details->where('JenisPenanganan', 'Part');

        $payload = [
            'noWorkOrder'     => $wo->IDWO,
            'idCustomer'      => $customer?->KodeCustomer ?? '',
            'hondaIdMekanik'  => $mekanik?->KodeMekanik ?? '',
            'noNJB'           => $notaJasa?->IDNJB ?? '',
            'tanggalNJB'      => $notaJasa?->WaktuNJB?->format('d/m/Y') ?? '',
            'totalHargaNJB'   => $wo->TotalBayarJasa,
            'noNSC'           => $notaPart?->NoNSC ?? '',
            'tanggalNSC'      => $notaPart?->TglNSC?->format('d/m/Y') ?? '',
            'totalHargaNSC'   => $wo->TotalBayarPart,
            'dealerId'        => '59055',
            'createdTime'     => $wo->created_at->format('d/m/Y H:i:s'),
            'modifiedTime'    => $wo->updated_at->format('d/m/Y H:i:s'),
            'njb' => $jasaDetails->map(fn ($d) => [
                'idJob'       => $d->Deskripsi,
                'hargaServis' => $d->Biaya,
                'createdTime' => $d->created_at->format('d/m/Y H:i:s'),
                'modifiedTime'=> $d->updated_at->format('d/m/Y H:i:s'),
            ])->values()->all(),
            'nsc' => $partDetails->map(fn ($d) => [
                'idJob'           => $wo->IDWO,
                'partsNumber'     => $d->Deskripsi,
                'kuantitas'       => $d->Qty,
                'hargaParts'      => $d->Qty > 0 ? (int) ($d->Biaya / $d->Qty) : 0,
                'totalHargaParts' => $d->Biaya,
                'createdTime'     => $d->created_at->format('d/m/Y H:i:s'),
                'modifiedTime'    => $d->updated_at->format('d/m/Y H:i:s'),
            ])->values()->all(),
        ];

        try {
            $response = Http::withHeaders([
                'DGI-API-Key' => 'dgi-key-sandbox:qMZCUr6k8Q',
            ])->post('https://dgitest.menara-agung.com/dgi-api/v1.5/inv2/add-ujian', $payload);

            Log::info('DGI API Response', [
                'IDWO'     => $wo->IDWO,
                'status'   => $response->status(),
                'body'     => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('DGI API Error', [
                'IDWO'    => $wo->IDWO,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
