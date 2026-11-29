<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ContentControllerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_update_goal_content_shown_on_landing_page(): void
    {
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.content.update'), [
            'hero_title' => 'Judul klinik',
            'hero_description' => 'Deskripsi klinik',
            'vision' => 'Visi klinik',
            'mission' => 'Misi klinik',
            'motto' => 'Moto klinik',
            'purpose_description' => 'Deskripsi tujuan terbaru.',
            'phone' => '+62 31 8472 800',
            'hero_title_en' => 'Clinic title',
            'hero_description_en' => 'Clinic description',
            'vision_en' => 'Clinic vision',
            'mission_en' => 'Clinic mission',
            'motto_en' => 'Clinic motto',
            'purpose_description_en' => 'Updated purpose description.',
            'organization_structure' => "Kepala Klinik | Dr. Contoh\n  Unit Pelayanan Medis | Dr. Medis",
            'organization_structure_en' => "Clinic Director | Dr. Example\n  Medical Service Unit | Dr. Medical",
            'video_url' => '',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('settings', [
            'key' => 'purpose_description_en',
            'value' => 'Updated purpose description.',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'organization_structure',
            'value' => "Kepala Klinik | Dr. Contoh\n  Unit Pelayanan Medis | Dr. Medis",
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'organization_structure_en',
            'value' => "Clinic Director | Dr. Example\n  Medical Service Unit | Dr. Medical",
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Deskripsi tujuan terbaru.')
            ->assertSeeText('Kepala Klinik')
            ->assertSeeText('Dr. Contoh')
            ->assertSeeText('Unit Pelayanan Medis')
            ->assertSeeText('Dr. Medis')
            ->assertDontSeeText('Mendampingi setiap langkah menuju hidup yang lebih sehat.');

        $this->actingAs($admin)->get(route('admin.content.edit'))
            ->assertOk()
            ->assertSee('name="organization_structure"', false);
    }

    public function test_admin_content_update_requires_a_purpose_description(): void
    {
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();
        Setting::put('purpose_description', 'Deskripsi yang sudah tersimpan');

        $response = $this->actingAs($admin)->put(route('admin.content.update'), [
            'hero_title' => 'Judul klinik',
            'hero_description' => 'Deskripsi klinik',
            'vision' => 'Visi klinik',
            'mission' => 'Misi klinik',
            'motto' => 'Moto klinik',
            'purpose_description' => '',
            'phone' => '+62 31 8472 800',
            'video_url' => '',
        ]);

        $response->assertSessionHasErrors('purpose_description');
        $this->assertDatabaseHas('settings', [
            'key' => 'purpose_description',
            'value' => 'Deskripsi yang sudah tersimpan',
        ]);
    }
}
