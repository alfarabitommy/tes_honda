<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterPartTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_loads(): void
    {
        $response = $this->get('/master-part');
        $response->assertStatus(200);
    }

    public function test_data_endpoint_returns_json(): void
    {
        $response = $this->getJson('/master-part/data');
        $response->assertStatus(200)->assertJsonPath('data', []);
    }

    public function test_store_creates_record(): void
    {
        $payload = [
            'PartNumber' => '42711K59A12',
            'NamaPart'   => 'Kampas Rem Depan',
            'Harga'      => 150000,
            'QtyStock'   => 10,
            'QtyRFS'     => 2,
            'QtyBook'    => 1,
        ];

        $response = $this->postJson('/master-part', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('master_parts', ['PartNumber' => '42711K59A12']);
    }

    public function test_store_validation_fails_on_empty(): void
    {
        $response = $this->postJson('/master-part', []);
        $response->assertStatus(422);

        $errors = $response->json('errors');
        $this->assertNotNull($errors);
        foreach (['PartNumber', 'NamaPart', 'Harga', 'QtyStock', 'QtyRFS', 'QtyBook'] as $key) {
            $this->assertArrayHasKey($key, $errors);
        }
    }

    public function test_update_modifies_record(): void
    {
        $this->postJson('/master-part', [
            'PartNumber' => '42711K59A12', 'NamaPart' => 'Kampas Rem', 'Harga' => 150000,
            'QtyStock' => 10, 'QtyRFS' => 2, 'QtyBook' => 1,
        ]);

        $response = $this->putJson('/master-part/42711K59A12', [
            'PartNumber' => '42711K59A12', 'NamaPart' => 'Kampas Rem Depan Ori',
            'Harga' => 175000, 'QtyStock' => 8, 'QtyRFS' => 3, 'QtyBook' => 0,
        ]);
        $response->assertStatus(200);

        $this->assertDatabaseHas('master_parts', ['QtyStock' => 8, 'Harga' => 175000]);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->postJson('/master-part', [
            'PartNumber' => '42711K59A12', 'NamaPart' => 'Test', 'Harga' => 1000,
            'QtyStock' => 1, 'QtyRFS' => 0, 'QtyBook' => 0,
        ]);

        $response = $this->deleteJson('/master-part/42711K59A12');
        $response->assertStatus(200);

        $this->assertDatabaseMissing('master_parts', ['PartNumber' => '42711K59A12']);
    }
}
