<?php

namespace Tests\Feature\Doctor;

use App\Models\Consultation;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_report_shows_response_duration_and_screening_count(): void
    {
        $doctor = User::factory()->create(['role' => 'dokter', 'active' => true]);
        $patient = User::factory()->create([
            'role' => 'member',
            'active' => true,
            'phone' => '081234567890',
        ]);

        $sentAt = now()->subMinutes(15);
        $repliedAt = $sentAt->copy()->addMinutes(5)->addSeconds(30);

        $consultation = new Consultation([
            'patient_id' => $patient->id,
            'complaint' => 'Demam sejak kemarin',
            'status' => Consultation::STATUS_ONGOING,
            'replied_by' => $doctor->id,
            'replied_at' => $repliedAt,
        ]);
        $consultation->setCreatedAt($sentAt);
        $consultation->setUpdatedAt($repliedAt);
        $consultation->save();

        Screening::create(['patient_id' => $patient->id, 'answers' => []]);
        Screening::create(['patient_id' => $patient->id, 'answers' => [], 'status' => Screening::STATUS_COMPLETED]);

        $this->actingAs($doctor)
            ->get(route('doctor.reports.index'))
            ->assertOk()
            ->assertSeeText('Rata-rata Waktu Balas')
            ->assertSeeText('5 menit 30 detik')
            ->assertSeeText('Jumlah Pasien Skrining')
            ->assertSeeText('Dari 1 chat dibalas');
    }

    public function test_doctor_reply_records_replied_timestamp_once(): void
    {
        $doctor = User::factory()->create(['role' => 'dokter', 'active' => true]);
        $patient = User::factory()->create([
            'role' => 'member',
            'active' => true,
            'phone' => '081234567890',
        ]);

        $sentAt = now()->subMinutes(10);
        $consultation = new Consultation([
            'patient_id' => $patient->id,
            'complaint' => 'Batuk kering',
            'status' => Consultation::STATUS_ONGOING,
        ]);
        $consultation->setCreatedAt($sentAt);
        $consultation->setUpdatedAt($sentAt);
        $consultation->save();

        $this->actingAs($doctor)
            ->postJson(route('doctor.reports.consultation.reply', $consultation))
            ->assertOk()
            ->assertJsonPath('ok', true);

        $consultation->refresh();
        $this->assertNotNull($consultation->replied_at);
        $this->assertSame($doctor->id, $consultation->replied_by);
        $this->assertNotNull($consultation->formattedResponseDuration());

        $firstRepliedAt = $consultation->replied_at->toIso8601String();

        $this->actingAs($doctor)
            ->postJson(route('doctor.reports.consultation.reply', $consultation))
            ->assertOk();

        $consultation->refresh();
        $this->assertSame($firstRepliedAt, $consultation->replied_at->toIso8601String());
    }

    public function test_doctor_report_pdf_export_succeeds(): void
    {
        $doctor = User::factory()->create(['role' => 'dokter', 'active' => true]);

        $response = $this->actingAs($doctor)
            ->get(route('doctor.reports.export'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
    }

    public function test_doctor_screenings_page_shows_screening_count_and_reply_duration(): void
    {
        $doctor = User::factory()->create(['role' => 'dokter', 'active' => true]);
        $patient = User::factory()->create(['role' => 'member', 'active' => true]);

        $sentAt = now()->subMinutes(12);
        $repliedAt = $sentAt->copy()->addMinutes(4)->addSeconds(15);

        $screening = new Screening([
            'patient_id' => $patient->id,
            'status' => Screening::STATUS_REPLYING,
            'replied_by' => $doctor->id,
            'replied_at' => $repliedAt,
            'answers' => ['patient_name' => 'Budi', 'complaint' => 'Pusing'],
        ]);
        $screening->setCreatedAt($sentAt);
        $screening->setUpdatedAt($repliedAt);
        $screening->save();

        $this->actingAs($doctor)
            ->get(route('doctor.screenings.index'))
            ->assertOk()
            ->assertSeeText('Jumlah Pasien Skrining')
            ->assertSeeText('Rata-rata Waktu Balas')
            ->assertSeeText('4 menit 15 detik')
            ->assertSeeText('Dari 1 chat dibalas');
    }
}
