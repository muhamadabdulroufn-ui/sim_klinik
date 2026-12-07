<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
            ->assertSee('organization_members', false)
            ->assertSee('Foto anggota');
    }

    public function test_admin_can_save_organization_members_and_upload_profile_photos(): void
    {
        Storage::fake('public');
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();
        $headId = (string) Str::uuid();
        $doctorId = (string) Str::uuid();

        $response = $this->actingAs($admin)->put(route('admin.content.update'), [
            'hero_title' => 'Judul klinik',
            'hero_description' => 'Deskripsi klinik',
            'vision' => 'Visi klinik',
            'mission' => 'Misi klinik',
            'motto' => 'Moto klinik',
            'purpose_description' => 'Deskripsi tujuan.',
            'phone' => '+62 31 8472 800',
            'video_url' => '',
            'organization_members' => [
                [
                    'id' => $headId,
                    'level' => 0,
                    'role' => 'Kepala Klinik',
                    'name' => 'dr. Paramita Sari',
                    'photo' => UploadedFile::fake()->image('kepala-klinik.png'),
                ],
                [
                    'id' => $doctorId,
                    'level' => 1,
                    'role' => 'Dokter Umum',
                    'name' => 'dr. David Sajid Muhammad',
                ],
            ],
        ]);

        $response->assertRedirect();
        $members = json_decode(Setting::get('organization_members'), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('Kepala Klinik', $members[0]['role']);
        $this->assertSame('dr. Paramita Sari', $members[0]['name']);
        $this->assertSame(0, $members[0]['level']);
        $this->assertNotEmpty($members[0]['photo']);
        Storage::disk('public')->assertExists($members[0]['photo']);
        $this->assertSame($doctorId, $members[1]['id']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('dr. Paramita Sari')
            ->assertSeeText('dr. David Sajid Muhammad')
            ->assertSee(Storage::disk('public')->url($members[0]['photo']), false);
    }

    public function test_organization_members_cannot_skip_a_hierarchy_level(): void
    {
        $admin = User::query()->where('email', 'admin@klik.unusa.ac.id')->firstOrFail();

        $response = $this->actingAs($admin)->from(route('admin.content.edit'))->put(route('admin.content.update'), [
            'hero_title' => 'Judul klinik',
            'hero_description' => 'Deskripsi klinik',
            'vision' => 'Visi klinik',
            'mission' => 'Misi klinik',
            'motto' => 'Moto klinik',
            'purpose_description' => 'Deskripsi tujuan.',
            'phone' => '+62 31 8472 800',
            'video_url' => '',
            'organization_members' => [
                [
                    'id' => (string) Str::uuid(),
                    'level' => 0,
                    'role' => 'Kepala Klinik',
                    'name' => 'dr. Contoh',
                ],
                [
                    'id' => (string) Str::uuid(),
                    'level' => 2,
                    'role' => 'Dokter Umum',
                    'name' => 'dr. Contoh',
                ],
            ],
        ]);

        $response->assertSessionHasErrors('organization_members.1.level');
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
