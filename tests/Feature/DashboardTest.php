<?php

namespace Tests\Feature;

use App\Models\Screening;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_operational_metrics_without_super_admin_controls(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Admin')
            ->assertSeeText('Total Pasien')
            ->assertSeeText('Aktivitas skrining')
            ->assertSeeInOrder([
                '<header class="flex min-h-[76px]',
                'aria-label="Ganti tema"',
                '</header>',
            ], false)
            ->assertDontSeeText('Akun terbaru')
            ->assertDontSeeText('Konfigurasi sistem');
    }

    public function test_admin_dashboard_summarizes_screenings_from_the_last_seven_days(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'active' => true]);
        $today = today();

        foreach ([
            $today->copy()->setTime(8, 0),
            $today->copy()->subDays(3)->setTime(8, 0),
            $today->copy()->subDays(8)->setTime(8, 0),
        ] as $createdAt) {
            $screening = new Screening(['answers' => []]);
            $screening->setCreatedAt($createdAt);
            $screening->setUpdatedAt($createdAt);
            $screening->save();
        }

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('2 skrining');
    }

    public function test_admin_can_switch_dashboard_to_english_from_the_header(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'active' => true]);

        $this->actingAs($admin)
            ->get(route('lang.switch', 'en'))
            ->assertRedirect();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Admin Dashboard')
            ->assertSeeText('Screening Activity')
            ->assertSeeText('Operations')
            ->assertSee('aria-label="Language"', false)
            ->assertSee('aria-current="true"', false);
    }

    public function test_super_admin_dashboard_shows_account_management_summary(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin Klinik',
            'email' => 'super.admin@example.test',
            'role' => 'super_admin',
            'active' => true,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Super Admin')
            ->assertSeeText('Akun terbaru')
            ->assertSeeText('Aktivitas skrining')
            ->assertSeeText('Admin Aktif')
            ->assertSeeText('super.admin@example.test')
            ->assertSeeText('Konfigurasi sistem');
    }

    public function test_doctor_dashboard_renders_as_the_default_doctor_page(): void
    {
        $doctor = User::factory()->create(['role' => 'dokter', 'active' => true]);

        $this->actingAs($doctor)
            ->get(route('doctor.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Dokter')
            ->assertSeeText('Skrining pasien terbaru')
            ->assertSeeText('Jadwal praktik hari ini');
    }

    public function test_doctor_dashboard_uses_the_selected_english_locale(): void
    {
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'active' => true,
            'preferred_locale' => 'en',
        ]);

        $this->actingAs($doctor)
            ->get(route('doctor.dashboard'))
            ->assertOk()
            ->assertSeeText('Doctor Dashboard')
            ->assertSeeText("Today's Practice Schedule")
            ->assertSeeText('Doctor Services');
    }

    public function test_member_cannot_open_staff_dashboards(): void
    {
        $member = User::factory()->create(['role' => 'member', 'active' => true]);

        $this->actingAs($member)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->get(route('doctor.dashboard'))
            ->assertForbidden();
    }
}
