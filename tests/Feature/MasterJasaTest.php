<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterJasaTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_loads(): void
    {
        $response = $this->get('/master-jasa');
        $response->assertStatus(200);
    }

    public function test_data_endpoint_returns_json(): void
    {
        $response = $this->getJson('/master-jasa/data');
        $response->assertStatus(200)->assertJsonPath('data', []);
    }

    public function test_store_creates_record(): void
    {
        $payload = [
            'IDJob'      => '00000BL063',
            'KodeMotor'  => 'BL-063',
            'Keterangan' => 'Ganti Oli Mesin',
            'Harga'      => 85000,
        ];

        $response = $this->postJson('/master-jasa', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('master_jasas', ['IDJob' => '00000BL063']);
    }

    public function test_store_validation_fails_on_empty(): void
    {
        $response = $this->postJson('/master-jasa', []);
        $response->assertStatus(422);

        $errors = $response->json('errors');
        $this->assertNotNull($errors);
        $this->assertArrayHasKey('IDJob', $errors);
        $this->assertArrayHasKey('KodeMotor', $errors);
        $this->assertArrayHasKey('Keterangan', $errors);
        $this->assertArrayHasKey('Harga', $errors);
    }

    public function test_store_validation_fails_on_duplicate(): void
    {
        $this->postJson('/master-jasa', [
            'IDJob' => '00000BL063', 'KodeMotor' => 'BL-063', 'Keterangan' => 'Test', 'Harga' => 1000,
        ]);

        $response = $this->postJson('/master-jasa', [
            'IDJob' => '00000BL063', 'KodeMotor' => 'BL-063', 'Keterangan' => 'Test', 'Harga' => 1000,
        ]);
        $response->assertStatus(422);
        $this->assertArrayHasKey('IDJob', $response->json('errors'));
    }

    public function test_update_modifies_record(): void
    {
        $this->postJson('/master-jasa', [
            'IDJob' => '00000BL063', 'KodeMotor' => 'BL-063', 'Keterangan' => 'Ganti Oli', 'Harga' => 85000,
        ]);

        $response = $this->putJson('/master-jasa/00000BL063', [
            'IDJob'      => '00000BL063',
            'KodeMotor'  => 'BL-063',
            'Keterangan' => 'Ganti Oli + Filter',
            'Harga'      => 120000,
        ]);
        $response->assertStatus(200);

        $this->assertDatabaseHas('master_jasas', ['IDJob' => '00000BL063', 'Harga' => 120000]);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->postJson('/master-jasa', [
            'IDJob' => '00000BL063', 'KodeMotor' => 'BL-063', 'Keterangan' => 'Test', 'Harga' => 1000,
        ]);

        $response = $this->deleteJson('/master-jasa/00000BL063');
        $response->assertStatus(200);

        $this->assertDatabaseMissing('master_jasas', ['IDJob' => '00000BL063']);
    }
}
