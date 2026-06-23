<?php
namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase; // Memastikan database di-reset setiap kali test berjalan

    public function test_can_store_courier_and_verify_database()
    {
        $payload = [
            'name' => 'Budiono Hadi Agung',
            'phone_number' => '08123456789',
            'vehicle_plate_number' => 'B 1234 CD',
            'level' => 3,
            'is_active' => true,
        ];

        // Hit API Endpoint untuk Store
        $response = $this->postJson('/api/couriers', $payload);

        // Assert response sukses
        $response->assertStatus(201);
        $response->assertJsonPath('success', true);

        // Assert data benar-benar tersimpan di database
        $this->assertDatabaseHas('couriers', [
            'name' => 'Budiono Hadi Agung',
            'level' => 3
        ]);
    }

    public function test_can_destroy_courier_and_verify_database_missing()
    {
        // Buat data kurir secara langsung
        $courier = Courier::factory()->create([
            'name' => 'Kurir Percobaan',
            'level' => 2
        ]);

        // Hit API Endpoint untuk Destroy
        $response = $this->deleteJson('/api/couriers/' . $courier->id);

        // Assert response sukses
        $response->assertStatus(200);

        // Assert data benar-benar hilang dari database
        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
            'name' => 'Kurir Percobaan'
        ]);
    }
}