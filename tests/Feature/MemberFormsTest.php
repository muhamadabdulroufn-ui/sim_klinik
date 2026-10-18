<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class MemberFormsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_valid_login_form_redirects_an_admin_to_the_dashboard(): void
    {
        $response = $this->post(route('login.store'), [
            'email' => 'admin@klik.unusa.ac.id',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_valid_registration_form_creates_a_member_account(): void
    {
        $email = 'member-'.Str::uuid().'@example.test';
        $nik = (string) random_int(1000000000000000, 9999999999999999);

        $response = $this->post(route('register.store'), [
            'name' => 'Pasien Uji',
            'nik' => $nik,
            'bpjs' => '',
            'birth_place' => 'Surabaya',
            'birth_date' => '1990-01-01',
            'gender' => 'perempuan',
            'address' => 'Surabaya',
            'email' => $email,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('member.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'nik' => $nik,
            'gender' => 'perempuan',
            'role' => 'member',
        ]);
    }

    public function test_valid_queue_form_creates_a_patient_queue(): void
    {
        $patient = User::query()->create([
            'name' => 'Pasien Antrean Uji',
            'email' => 'queue-'.Str::uuid().'@example.test',
            'password' => 'secret123',
            'role' => 'member',
            'active' => true,
        ]);

        $response = $this->actingAs($patient)->post(route('member.queues.store'), [
            'date' => now()->toDateString(),
            'payer' => 'umum',
            'complaint' => 'Demam sejak kemarin',
        ]);

        $response->assertRedirect(route('member.dashboard'));
        $this->assertDatabaseHas('queues', [
            'patient_id' => $patient->id,
            'payer' => 'umum',
            'complaint' => 'Demam sejak kemarin',
            'status' => 'menunggu',
        ]);
    }
}
