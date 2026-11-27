<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BidangManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_a_bidang_and_see_it_in_the_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('teknis.index'))
            ->assertOk()
            ->assertSee('Tambah Bidang')
            ->assertSee('name="kode"', false);

        $this->actingAs($admin)->post(route('teknis.store'), [
            'kode' => 'TEK-05',
            'nama' => 'Statistik Baru',
            'koordinator' => 'Koordinator Baru',
            'status' => 'aktif',
        ])->assertRedirect(route('teknis.index'));

        $this->assertDatabaseHas('bidangs', [
            'kode' => 'TEK-05',
            'nama' => 'Statistik Baru',
            'koordinator' => 'Koordinator Baru',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('teknis.index'))
            ->assertOk()
            ->assertSee('Statistik Baru');
    }

    public function test_bidang_code_must_be_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Bidang::create([
            'kode' => 'TEK-05',
            'nama' => 'Statistik Baru',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)->post(route('teknis.store'), [
            'kode' => 'TEK-05',
            'nama' => 'Bidang Duplikat',
            'status' => 'aktif',
        ])->assertSessionHasErrors('kode');
    }
}
