<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterMekanikTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_loads(): void
    {
        $response = $this->get('/master-mekanik');
        $response->assertStatus(200);
    }

    public function test_data_endpoint_returns_json(): void
    {
        $response = $this->getJson('/master-mekanik/data');
        $response->assertStatus(200)->assertJsonPath('data', []);
    }

    public function test_store_creates_record(): void
    {
        $payload = [
            'KodeMekanik'  => 'MK-001',
            'NamaMekanik'  => 'Budi Santoso',
            'NoTelp'       => '081234567890',
            'Spesialisasi' => 'Mesin',
        ];

        $response = $this->postJson('/master-mekanik', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('master_mekaniks', ['KodeMekanik' => 'MK-001']);
    }

    public function test_store_validation_fails_on_empty(): void
    {
        $response = $this->postJson('/master-mekanik', []);
        $response->assertStatus(422);

        $errors = $response->json('errors');
        $this->assertNotNull($errors);
        foreach (['KodeMekanik', 'NamaMekanik', 'NoTelp'] as $key) {
            $this->assertArrayHasKey($key, $errors);
        }
    }

    public function test_spesialisasi_is_nullable(): void
    {
        $payload = [
            'KodeMekanik'  => 'MK-002',
            'NamaMekanik'  => 'Andi',
            'NoTelp'       => '0811111111',
            'Spesialisasi' => null,
        ];

        $response = $this->postJson('/master-mekanik', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('master_mekaniks', ['KodeMekanik' => 'MK-002', 'Spesialisasi' => null]);
    }

    public function test_update_modifies_record(): void
    {
        $this->postJson('/master-mekanik', [
            'KodeMekanik' => 'MK-001', 'NamaMekanik' => 'Budi', 'NoTelp' => '081234567890', 'Spesialisasi' => 'Mesin',
        ]);
        $id = \App\Models\MasterMekanik::where('KodeMekanik', 'MK-001')->first()->id;

        $response = $this->putJson("/master-mekanik/{$id}", [
            'KodeMekanik'  => 'MK-001',
            'NamaMekanik'  => 'Budi Santoso Updated',
            'NoTelp'       => '081111111111',
            'Spesialisasi' => 'Mesin, Kelistrikan',
        ]);
        $response->assertStatus(200);

        $this->assertDatabaseHas('master_mekaniks', ['NamaMekanik' => 'Budi Santoso Updated']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->postJson('/master-mekanik', [
            'KodeMekanik' => 'MK-001', 'NamaMekanik' => 'Test', 'NoTelp' => '081234567890',
        ]);
        $id = \App\Models\MasterMekanik::where('KodeMekanik', 'MK-001')->first()->id;

        $response = $this->deleteJson("/master-mekanik/{$id}");
        $response->assertStatus(200);

        $this->assertDatabaseMissing('master_mekaniks', ['KodeMekanik' => 'MK-001']);
    }
}
