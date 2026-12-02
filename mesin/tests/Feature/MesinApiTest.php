<?php

namespace Tests\Feature;

use App\Models\Mesin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MesinApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_and_filter_mesins_via_api(): void
    {
        Mesin::create(['kode_mesin' => 'MSN-001', 'merek' => 'LG', 'model' => 'Front Load']);
        Mesin::create(['kode_mesin' => 'MSN-002', 'merek' => 'Samsung', 'model' => 'EcoBubble']);

        $this->getJson('/api/mesins')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/mesins?merek=LG')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.kode_mesin', 'MSN-001');
    }

    public function test_can_create_mesin_and_validates_payload_via_api(): void
    {
        $this->postJson('/api/mesins', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['kode_mesin', 'merek', 'model']);

        $this->postJson('/api/mesins', [
            'kode_mesin' => 'MSN-010',
            'merek' => 'Electrolux',
            'model' => 'myPRO 10Kg',
        ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.kode_mesin', 'MSN-010');

        $this->assertDatabaseHas('mesins', ['kode_mesin' => 'MSN-010']);
    }

    public function test_can_show_mesin_and_returns_404_when_missing(): void
    {
        $mesin = Mesin::create([
            'kode_mesin' => 'MSN-020',
            'merek' => 'Speed Queen',
            'model' => 'Commercial',
        ]);

        $this->getJson("/api/mesins/{$mesin->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.kode_mesin', 'MSN-020');

        $this->getJson('/api/mesins/99999')
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_put_requires_all_fields_while_patch_allows_partial_update(): void
    {
        $mesin = Mesin::create([
            'kode_mesin' => 'MSN-030',
            'merek' => 'Maytag',
            'model' => 'Dryer 15Kg',
        ]);

        $this->putJson("/api/mesins/{$mesin->id}", [
            'model' => 'Dryer 20Kg',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['kode_mesin', 'merek']);

        $this->patchJson("/api/mesins/{$mesin->id}", [
            'model' => 'Dryer 20Kg',
        ])
            ->assertOk()
            ->assertJsonPath('data.kode_mesin', 'MSN-030')
            ->assertJsonPath('data.model', 'Dryer 20Kg');

        $this->putJson("/api/mesins/{$mesin->id}", [
            'kode_mesin' => 'MSN-031',
            'merek' => 'Bosch',
            'model' => 'Serie 6',
        ])
            ->assertOk()
            ->assertJsonPath('data.kode_mesin', 'MSN-031')
            ->assertJsonPath('data.merek', 'Bosch')
            ->assertJsonPath('data.model', 'Serie 6');
    }

    public function test_can_delete_mesin_via_api(): void
    {
        $mesin = Mesin::create([
            'kode_mesin' => 'MSN-040',
            'merek' => 'LG',
            'model' => 'Washer 10Kg',
        ]);

        $this->deleteJson("/api/mesins/{$mesin->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('mesins', ['id' => $mesin->id]);
    }
}
