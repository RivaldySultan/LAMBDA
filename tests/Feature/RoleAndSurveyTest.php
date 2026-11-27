<?php

namespace Tests\Feature;

use App\Models\Survei;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndSurveyTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_can_use_their_dashboard_and_shared_pages_but_not_admin_pages(): void
    {
        $pegawai = User::factory()->create(['role' => 'pegawai']);

        $this->actingAs($pegawai)->get(route('dashboard'))->assertOk()->assertViewIs('pegawai.dashboard');
        $this->actingAs($pegawai)->get(route('info.index'))->assertOk();
        $this->actingAs($pegawai)->get(route('survei.index'))->assertForbidden();
    }

    public function test_admin_can_manage_survey_agendas(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('survei.index'))->assertOk();
        $this->post(route('survei.store'), [
            'kode' => 'SUSENAS-27',
            'nama' => 'Survei Sosial Ekonomi Nasional',
            'periode' => 'Januari 2027',
            'status' => 'direncanakan',
        ])->assertRedirect(route('survei.index'));

        $survei = Survei::firstOrFail();
        $this->assertDatabaseHas('surveis', ['id' => $survei->id, 'kode' => 'SUSENAS-27']);

        $this->put(route('survei.update', $survei), [
            'kode' => 'SUSENAS-27',
            'nama' => 'Susenas',
            'periode' => 'Februari 2027',
            'status' => 'berjalan',
        ])->assertRedirect(route('survei.index'));
        $this->assertDatabaseHas('surveis', ['id' => $survei->id, 'status' => 'berjalan']);

        $this->delete(route('survei.destroy', $survei))->assertRedirect(route('survei.index'));
        $this->assertDatabaseMissing('surveis', ['id' => $survei->id]);
    }
}
