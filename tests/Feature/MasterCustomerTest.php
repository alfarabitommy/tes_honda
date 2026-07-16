<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterCustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_loads(): void
    {
        $response = $this->get('/master-customer');
        $response->assertStatus(200);
    }

    public function test_data_endpoint_returns_json(): void
    {
        $response = $this->getJson('/master-customer/data');
        $response->assertStatus(200)->assertJsonPath('data', []);
    }

    public function test_store_creates_record(): void
    {
        $payload = [
            'KodeCustomer'  => 'CUS-001',
            'NamaCustomer'  => 'Ahmad Fauzi',
            'NoTelp'        => '081298765432',
            'NoPolisi'      => 'B 1234 XYZ',
            'TipeKendaraan' => 'Honda Beat 2020',
        ];

        $response = $this->postJson('/master-customer', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('master_customers', ['KodeCustomer' => 'CUS-001']);
    }

    public function test_store_validation_fails_on_empty(): void
    {
        $response = $this->postJson('/master-customer', []);
        $response->assertStatus(422);

        $errors = $response->json('errors');
        $this->assertNotNull($errors);
        foreach (['KodeCustomer', 'NamaCustomer', 'NoTelp', 'NoPolisi'] as $key) {
            $this->assertArrayHasKey($key, $errors);
        }
    }

    public function test_tipe_kendaraan_is_nullable(): void
    {
        $payload = [
            'KodeCustomer'  => 'CUS-100',
            'NamaCustomer'  => 'Rina',
            'NoTelp'        => '0811111111',
            'NoPolisi'      => 'B 9999 AA',
            'TipeKendaraan' => null,
        ];

        $response = $this->postJson('/master-customer', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('master_customers', ['KodeCustomer' => 'CUS-100', 'TipeKendaraan' => null]);
    }

    public function test_update_modifies_record(): void
    {
        $this->postJson('/master-customer', [
            'KodeCustomer' => 'CUS-001', 'NamaCustomer' => 'Ahmad', 'NoTelp' => '0812',
            'NoPolisi' => 'B 1234 XYZ', 'TipeKendaraan' => 'Beat',
        ]);
        $id = \App\Models\MasterCustomer::where('KodeCustomer', 'CUS-001')->first()->id;

        $response = $this->putJson("/master-customer/{$id}", [
            'KodeCustomer'  => 'CUS-001',
            'NamaCustomer'  => 'Ahmad Fauzi Updated',
            'NoTelp'        => '081298765432',
            'NoPolisi'      => 'B 5678 ZZZ',
            'TipeKendaraan' => 'Honda Vario 2022',
        ]);
        $response->assertStatus(200);

        $this->assertDatabaseHas('master_customers', ['NoPolisi' => 'B 5678 ZZZ']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->postJson('/master-customer', [
            'KodeCustomer' => 'CUS-001', 'NamaCustomer' => 'Test', 'NoTelp' => '0812',
            'NoPolisi' => 'B 1234 XYZ',
        ]);
        $id = \App\Models\MasterCustomer::where('KodeCustomer', 'CUS-001')->first()->id;

        $response = $this->deleteJson("/master-customer/{$id}");
        $response->assertStatus(200);

        $this->assertDatabaseMissing('master_customers', ['KodeCustomer' => 'CUS-001']);
    }
}
