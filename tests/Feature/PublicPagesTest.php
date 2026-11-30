<?php

namespace Tests\Feature;

use App\Models\Room;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_homepage_loads(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Setiap ide');
    }

    public function test_room_catalog_can_be_opened(): void
    {
        Room::query()->create([
            'name' => 'Ruang Uji', 'slug' => 'ruang-uji', 'category' => 'Ruang pertemuan',
            'building' => 'Gedung Uji', 'capacity' => 20, 'is_active' => true,
            'is_bookable' => true,
        ]);

        $this->get('/ruangan')->assertOk()->assertSee('Ruang Uji');
        $this->get('/ruangan/ruang-uji')->assertOk()->assertSee('Ruang Uji');
    }
}
