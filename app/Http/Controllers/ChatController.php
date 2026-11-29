<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function __invoke(ChatRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $message = $validated['message'];
        $mode = $validated['mode'] ?? 'general';
        $apiKey = config('services.openai.key') ?: config('services.anthropic.key');

        if ($apiKey) {
            try {
                $answer = config('services.anthropic.key')
                    ? $this->askAnthropic($validated, $apiKey, $mode)
                    : $this->askOpenAi($validated, $apiKey, $mode);

                return response()->json(['answer' => $answer]);
            } catch (ConnectionException $exception) {
                Log::warning('Nusa AI provider is unreachable; using local clinic responses.', [
                    'provider' => config('services.anthropic.key') ? 'anthropic' : 'openai',
                    'exception' => $exception::class,
                ]);
            } catch (\Illuminate\Http\Client\RequestException $exception) {
                Log::warning('Nusa AI provider returned an unsuccessful response; using local clinic responses.', [
                    'provider' => config('services.anthropic.key') ? 'anthropic' : 'openai',
                    'status' => $exception->response->status(),
                ]);
            }
        }

        $fallbackAnswer = $mode === 'screening'
            ? $this->screeningFallback($validated)
            : $this->fallback($message);

        return response()->json(['answer' => $fallbackAnswer]);
    }

    private function askOpenAi(array $input, string $apiKey, string $mode = 'general'): string
    {
        $history = array_map(
            fn (array $item): array => ['role' => $item['role'], 'content' => $item['content']],
            $input['history'] ?? [],
        );
        $systemPrompt = $mode === 'screening'
            ? $this->screeningSystemPrompt($input['patient_context'] ?? [])
            : $this->systemPrompt();

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(12)
            ->post(config('services.openai.endpoint'), [
                'model' => config('services.openai.model'),
                'messages' => array_merge([
                    ['role' => 'system', 'content' => $systemPrompt],
                ], $history, [
                    ['role' => 'user', 'content' => $input['message']],
                ]),
                'temperature' => 0.4,
            ])
            ->throw()
            ->json('choices.0.message.content');

        return is_string($response) && $response !== ''
            ? $response
            : ($mode === 'screening' ? $this->screeningFallback($input) : $this->fallback($input['message']));
    }

    private function askAnthropic(array $input, string $apiKey, string $mode = 'general'): string
    {
        $messages = array_map(
            fn (array $item): array => ['role' => $item['role'], 'content' => $item['content']],
            $input['history'] ?? [],
        );
        $messages[] = ['role' => 'user', 'content' => $input['message']];
        $systemPrompt = $mode === 'screening'
            ? $this->screeningSystemPrompt($input['patient_context'] ?? [])
            : $this->systemPrompt();

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
        ])
            ->acceptJson()
            ->timeout(12)
            ->post(config('services.anthropic.endpoint'), [
                'model' => config('services.anthropic.model'),
                'max_tokens' => 600,
                'system' => $systemPrompt,
                'messages' => $messages,
            ])
            ->throw()
            ->json('content.0.text');

        return is_string($response) && $response !== ''
            ? $response
            : ($mode === 'screening' ? $this->screeningFallback($input) : $this->fallback($input['message']));
    }

    private function screeningSystemPrompt(array $context): string
    {
        $name = $context['name'] ?? 'Pasien';
        $age = $context['age'] ?? '-';
        $gender = $context['gender'] ?? '-';
        $complaint = $context['complaint'] ?? '-';

        return "Anda adalah dr. Nusa, asisten skrining awal Klinik Pratama UNUSA. Pasien bernama {$name} (Usia: {$age}, Jenis kelamin: {$gender}) dengan keluhan awal: \"{$complaint}\".\n"
            ."Aturan wajib:\n"
            ."1. Sapa pasien secara empatik dengan namanya dan ajukan MAKSIMAL 3 pertanyaan lanjutan SATU PER SATU (durasi keluhan, tingkat keparahan/skala nyeri 1-10, gejala penyerta & riwayat alergi obat).\n"
            ."2. Jangan pernah memberikan diagnosis medis pasti.\n"
            ."3. Setelah pasien menjawab minimal 3 pertanyaan (atau jika ada tanda bahaya darurat seperti sesak napas berat/nyeri dada/pingsan), akhiri jawaban dengan ringkasan singkat lalu WAJIB sertakan tag persis [SKRINING_SELESAI] diikuti baris URGENSI: Rendah/Sedang/Tinggi.";
    }

    private function screeningFallback(array $input): string
    {
        $history = $input['history'] ?? [];
        $userTurns = count(array_filter($history, fn (array $item) => ($item['role'] ?? '') === 'user'));
        $msg = mb_strtolower((string) ($input['message'] ?? ''));
        $name = $input['patient_context']['name'] ?? 'Bapak/Ibu';

        $emergencyWords = ['sesak', 'nyeri dada', 'pingsan', 'kejang', 'pendarahan berat', 'tidak sadar', 'lumpuh'];
        foreach ($emergencyWords as $word) {
            if (str_contains($msg, $word)) {
                return "Terima kasih {$name}. Karena ada keluhan yang perlu kewaspadaan tinggi, sebaiknya segera menuju IGD terdekat atau hubungi 119 untuk penanganan cepat.\n\n[SKRINING_SELESAI]\nURGENSI: Tinggi";
            }
        }

        if ($userTurns === 0) {
            return "Halo {$name}, saya dr. Nusa. Sudah berapa lama keluhan tersebut Anda rasakan, dan apakah muncul terus-menerus atau hilang timbul?";
        }

        if ($userTurns === 1) {
            return "Baik, saya catat. Dari skala 1 sampai 10, seberapa mengganggu keluhan ini, dan apakah ada gejala penyerta lain seperti demam, pusing, atau mual?";
        }

        if ($userTurns === 2) {
            return "Satu pertanyaan terakhir ya {$name}: apakah Anda memiliki riwayat alergi obat atau penyakit penyerta sebelumnya, dan sudah minum obat apa sejauh ini?";
        }

        return "Terima kasih {$name}, data skrining awal Anda sudah lengkap saya rangkum. Silakan tinjau dokumen hasil skrining dan konsultasikan langsung dengan dokter kami via WhatsApp.\n\n[SKRINING_SELESAI]\nURGENSI: Sedang";
    }

    private function systemPrompt(): string
    {
        return 'Anda adalah Nusa, asisten informasi KLIK Pratama UNUSA di Surabaya. Jawab dalam bahasa Indonesia dengan ramah dan ringkas. Informasikan bahwa layanan klinik buka Senin-Jumat 08.00-20.00, Sabtu 08.00-14.00, Minggu tutup. Untuk kondisi gawat darurat, sarankan segera ke IGD atau hubungi 119; jangan mendiagnosis atau menggantikan tenaga medis.';
    }

    private function fallback(string $message): string
    {
        $text = mb_strtolower($message);

        if (str_contains($text, 'darurat') || str_contains($text, 'igd') || str_contains($text, 'sesak')) {
            return 'Jika kondisinya gawat atau memburuk, segera menuju IGD terdekat atau hubungi 119. Nusa tidak dapat menggantikan pemeriksaan tenaga medis.';
        }

        if (str_contains($text, 'jam') || str_contains($text, 'buka') || str_contains($text, 'jadwal')) {
            return 'KLIK Pratama UNUSA melayani Senin–Jumat pukul 08.00–20.00, Sabtu pukul 08.00–14.00, dan tutup pada hari Minggu.';
        }

        if (str_contains($text, 'layanan') || str_contains($text, 'dokter') || str_contains($text, 'klinik')) {
            return 'KLIK Pratama UNUSA menyediakan layanan kesehatan primer dan pemeriksaan dokter. Anda dapat melihat daftar layanan di halaman ini atau membuat janji melalui tombol “Buat Janji Sekarang”.';
        }

        if (str_contains($text, 'bpjs') || str_contains($text, 'asuransi')) {
            return 'Klinik melayani pasien BPJS dan umum. Siapkan kartu BPJS yang masih aktif saat pendaftaran.';
        }

        return 'Terima kasih sudah menghubungi Nusa. Silakan tanyakan jam pelayanan, layanan klinik, pendaftaran, atau BPJS. Untuk keluhan medis, konsultasikan langsung dengan tenaga kesehatan.';
    }
}
