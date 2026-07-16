<?php

namespace Tests\Feature;

use App\Models\DetailWorkOrder;
use App\Models\FormServiceAdvisor;
use App\Models\MasterCustomer;
use App\Models\MasterMekanik;
use App\Models\MasterPart;
use App\Models\NotaSukuCadangH3;
use App\Models\NotaSukuCadangSO;
use App\Models\WorkOrder;
use App\Services\IdGeneratorService;
use App\Services\WorkOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WorkOrderServiceTest extends TestCase
{
    use RefreshDatabase;

    protected WorkOrderService $service;
    protected MasterCustomer $customer;
    protected MasterMekanik $mekanik;
    protected MasterPart $part;
    protected FormServiceAdvisor $formSA;
    protected WorkOrder $wo;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(WorkOrderService::class);

        $this->customer = MasterCustomer::create([
            'KodeCustomer'   => 'CUST-001',
            'NamaCustomer'   => 'Test Customer',
            'NoTelp'         => '081234567890',
            'NoPolisi'       => 'B 1234 XYZ',
            'TipeKendaraan'   => 'Supra X',
        ]);

        $this->mekanik = MasterMekanik::create([
            'KodeMekanik'    => 'MEK-001',
            'NamaMekanik'    => 'Test Mekanik',
            'NoTelp'         => '081111111111',
        ]);

        $this->part = MasterPart::create([
            'PartNumber'     => 'PT-001',
            'NamaPart'       => 'Kampas Rem',
            'Harga'          => 50000,
            'QtyStock'       => 100,
            'QtyRFS'         => 10,
            'QtyBook'        => 5,
        ]);

        $this->formSA = FormServiceAdvisor::create([
            'IDFormSA'        => 'SA/2026/59055/0001',
            'IDCustomer'      => $this->customer->id,
            'WaktuFormSA'     => now(),
            'KeluhanKonsumen'  => 'Rem blong',
            'NoPlat'          => 'B 1234 XYZ',
        ]);

        $this->wo = $this->service->generateWOFromSA($this->formSA, $this->mekanik->id);
    }

    public function test_generate_wo_creates_correct_status_and_totals()
    {
        $this->assertEquals('Open', $this->wo->StatusWO);
        $this->assertEquals(0, $this->wo->TotalBayarJasa);
        $this->assertEquals(0, $this->wo->TotalBayarPart);
        $this->assertEquals(0, $this->wo->TotalBayarKeseluruhan);
        $this->assertEquals($this->mekanik->id, $this->wo->IDMekanik);
    }

    public function test_add_part_updates_stock_and_totals_correctly()
    {
        $initialRfs = $this->part->QtyRFS;  // 10
        $initialBook = $this->part->QtyBook; // 5
        $qty = 2;

        $detail = $this->service->addPart($this->wo, [
            'PartNumber' => $this->part->PartNumber,
            'Qty'        => $qty,
            'Deskripsi'  => 'Ganti kampas rem',
            'Harga'      => $this->part->Harga,
        ]);

        $this->part->refresh();

        // Stock mutation
        $this->assertEquals($initialRfs - $qty, $this->part->QtyRFS);
        $this->assertEquals($initialBook + $qty, $this->part->QtyBook);

        // Detail created
        $this->assertEquals('Part', $detail->JenisPenanganan);
        $this->assertEquals($this->part->Harga * $qty, $detail->Biaya);
        $this->assertEquals($qty, $detail->Qty);

        // NSC header created
        $nsc = NotaSukuCadangSO::where('IDWO', $this->wo->IDWO)->first();
        $this->assertNotNull($nsc);
        $this->assertEquals($this->part->Harga * $qty, $nsc->Amount);

        // NSC detail created
        $h3 = NotaSukuCadangH3::where('IDWO', $this->wo->IDWO)->first();
        $this->assertNotNull($h3);
        $this->assertEquals($qty, $h3->Qty);
        $this->assertEquals($this->part->Harga * $qty, $h3->JumlahBayar);

        // WO totals updated
        $this->wo->refresh();
        $this->assertEquals(0, $this->wo->TotalBayarJasa);
        $this->assertEquals($this->part->Harga * $qty, $this->wo->TotalBayarPart);
        $this->assertEquals($this->part->Harga * $qty, $this->wo->TotalBayarKeseluruhan);
    }

    public function test_add_jasa_updates_totals_correctly()
    {
        $detail = $this->service->addJasa($this->wo, [
            'Deskripsi' => 'Ganti oli',
            'Biaya'     => 85000,
            'IDMekanik' => $this->mekanik->id,
            'TipeUnit'  => 'Supra X 125',
        ]);

        $this->assertEquals('Jasa', $detail->JenisPenanganan);
        $this->assertEquals(85000, $detail->Biaya);
        $this->assertNull($detail->Qty);

        $this->wo->refresh();
        $this->assertEquals(85000, $this->wo->TotalBayarJasa);
        $this->assertEquals(0, $this->wo->TotalBayarPart);
        $this->assertEquals(85000, $this->wo->TotalBayarKeseluruhan);
    }

    public function test_add_jasa_and_part_merge_totals()
    {
        // Add part
        $this->service->addPart($this->wo, [
            'PartNumber' => $this->part->PartNumber,
            'Qty'        => 1,
            'Deskripsi'  => 'Ganti kampas',
            'Harga'      => $this->part->Harga,
        ]);

        // Add jasa
        $this->service->addJasa($this->wo, [
            'Deskripsi' => 'Servis ringan',
            'Biaya'     => 100000,
            'IDMekanik' => $this->mekanik->id,
            'TipeUnit'  => 'Supra X',
        ]);

        $this->wo->refresh();
        $this->assertEquals(100000, $this->wo->TotalBayarJasa);
        $this->assertEquals(50000, $this->wo->TotalBayarPart);
        $this->assertEquals(150000, $this->wo->TotalBayarKeseluruhan);
    }

    public function test_complete_wo_finalizes_stock()
    {
        Http::fake(['api.pusat.bengkel.com/*' => Http::response(['status' => 'ok'], 200)]);

        // Add part: QtyRFS dec by 3, QtyBook inc by 3
        $this->service->addPart($this->wo, [
            'PartNumber' => $this->part->PartNumber,
            'Qty'        => 3,
            'Deskripsi'  => 'Ganti kampas',
            'Harga'      => $this->part->Harga,
        ]);

        $this->part->refresh();
        // After addPart: RFS = 10-3=7, Book = 5+3=8
        $this->assertEquals(7, $this->part->QtyRFS);
        $this->assertEquals(8, $this->part->QtyBook);

        // Complete WO: QtyBook should decrement by 3 → Book = 8-3=5
        $this->service->completeWO($this->wo);

        $this->part->refresh();
        $this->assertEquals(5, $this->part->QtyBook, 'QtyBook must be returned to original after completion');
        $this->assertEquals(7, $this->part->QtyRFS, 'QtyRFS must remain unchanged after completion');

        $this->wo->refresh();
        $this->assertEquals('Selesai', $this->wo->StatusWO);
    }

    public function test_complete_wo_calls_sync_api()
    {
        Http::fake([
            'dgitest.menara-agung.com/*' => Http::response(['status' => 'ok'], 200),
        ]);

        $this->service->completeWO($this->wo);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://dgitest.menara-agung.com/dgi-api/v1.5/inv2/add-ujian'
                && $request['noWorkOrder'] === $this->wo->IDWO
                && $request['dealerId'] === '59055'
                && $request->headers()['DGI-API-Key'][0] === 'dgi-key-sandbox:qMZCUr6k8Q';
        });
    }

    public function test_add_part_multiple_times_upserts_nsc_header()
    {
        $this->service->addPart($this->wo, [
            'PartNumber' => $this->part->PartNumber,
            'Qty'        => 1,
            'Deskripsi'  => 'Part A',
            'Harga'      => $this->part->Harga,
        ]);

        // Second part addition should NOT create a new NSC header
        $this->service->addPart($this->wo, [
            'PartNumber' => $this->part->PartNumber,
            'Qty'        => 2,
            'Deskripsi'  => 'Part B',
            'Harga'      => $this->part->Harga,
        ]);

        $nscCount = NotaSukuCadangSO::where('IDWO', $this->wo->IDWO)->count();
        $h3Count = NotaSukuCadangH3::where('IDWO', $this->wo->IDWO)->count();

        $this->assertEquals(1, $nscCount, 'Only one NSC header per WO');
        $this->assertEquals(2, $h3Count, 'Two NSC detail rows');
    }

    public function test_nsc_id_matches_required_format()
    {
        $this->service->addPart($this->wo, [
            'PartNumber' => $this->part->PartNumber,
            'Qty'        => 1,
            'Deskripsi'  => 'Test',
            'Harga'      => $this->part->Harga,
        ]);

        $nsc = NotaSukuCadangSO::where('IDWO', $this->wo->IDWO)->first();
        $this->assertMatchesRegularExpression(
            '/^NSC\/\d{2}\/\d{2}\/59055\/\d{5}$/',
            $nsc->NoNSC
        );
    }
}
