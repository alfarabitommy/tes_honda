<?php

namespace Tests\Feature;

use App\Models\FormServiceAdvisor;
use App\Models\MasterCustomer;
use App\Models\MasterMekanik;
use App\Models\WorkOrder;
use App\Services\IdGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdGeneratorServiceTest extends TestCase
{
    use RefreshDatabase;

    protected IdGeneratorService $service;
    protected MasterCustomer $customer;
    protected MasterMekanik $mekanik;
    protected FormServiceAdvisor $formSA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(IdGeneratorService::class);

        $this->customer = MasterCustomer::create([
            'KodeCustomer'  => 'CUST-001',
            'NamaCustomer'  => 'Test Cust',
            'NoTelp'        => '0812',
            'NoPolisi'      => 'B 0 A',
            'TipeKendaraan' => 'Beat',
        ]);

        $this->mekanik = MasterMekanik::create([
            'KodeMekanik' => 'MEK-001',
            'NamaMekanik' => 'Test Mek',
            'NoTelp'      => '0811',
        ]);

        $this->formSA = FormServiceAdvisor::create([
            'IDFormSA'       => 'SA/2026/59055/0000',
            'IDCustomer'     => $this->customer->id,
            'WaktuFormSA'    => now(),
            'KeluhanKonsumen' => 'Test',
            'NoPlat'         => 'B 0 A',
        ]);
    }

    public function test_generates_form_sa_id_format()
    {
        $id = $this->service->generateFormSAId();

        $this->assertMatchesRegularExpression(
            '/^SA\/\d{4}\/59055\/\d{4}$/',
            $id,
            "Form SA ID must match SA/YYYY/59055/XXXX"
        );
    }

    public function test_generates_wo_id_format()
    {
        $id = $this->service->generateWOId();

        $this->assertMatchesRegularExpression(
            '/^WO\/\d{2}\/\d{2}\/59055\/\d{5}$/',
            $id,
            "WO ID must match WO/YY/MM/59055/XXXXX"
        );
    }

    public function test_generates_njb_id_format()
    {
        $id = $this->service->generateNJBId();

        $this->assertMatchesRegularExpression(
            '/^NJB\/\d{2}\/\d{2}\/59055\/\d{5}$/',
            $id,
            "NJB ID must match NJB/YY/MM/59055/XXXXX"
        );
    }

    public function test_generates_nsc_id_format()
    {
        $id = $this->service->generateNSCId();

        $this->assertMatchesRegularExpression(
            '/^NSC\/\d{2}\/\d{2}\/59055\/\d{5}$/',
            $id,
            "NSC ID must match NSC/YY/MM/59055/XXXXX"
        );
    }

    public function test_form_sa_sequence_increments()
    {
        $first = $this->service->generateFormSAId();
        // Persist so next call finds it
        FormServiceAdvisor::create([
            'IDFormSA'       => $first,
            'IDCustomer'     => $this->customer->id,
            'WaktuFormSA'    => now(),
            'KeluhanKonsumen' => 'Test',
            'NoPlat'         => 'B 0001 AA',
        ]);

        $second = $this->service->generateFormSAId();

        $this->assertNotSame($first, $second, 'Second ID must differ from first');
        $this->assertTrue($second > $first, 'Second ID must be lexicographically greater');
    }

    public function test_wo_sequence_increments()
    {
        $first = $this->service->generateWOId();
        WorkOrder::create([
            'IDWO'     => $first,
            'IDFormSA' => $this->formSA->IDFormSA,
            'WaktuWO'  => now(),
            'IDMekanik' => $this->mekanik->id,
        ]);

        $second = $this->service->generateWOId();

        $this->assertNotSame($first, $second);
        $this->assertTrue($second > $first);
    }

    public function test_wo_id_uses_current_year_month()
    {
        $id = $this->service->generateWOId();
        $ym = now()->format('y/m');

        $this->assertStringContainsString("WO/{$ym}/59055/", $id);
    }

    public function test_form_sa_id_uses_full_year()
    {
        $id = $this->service->generateFormSAId();
        $year = now()->format('Y');

        $this->assertStringContainsString("SA/{$year}/59055/", $id);
    }

    public function test_nsc_id_uses_current_year_month()
    {
        $id = $this->service->generateNSCId();
        $ym = now()->format('y/m');

        $this->assertStringContainsString("NSC/{$ym}/59055/", $id);
    }
}
