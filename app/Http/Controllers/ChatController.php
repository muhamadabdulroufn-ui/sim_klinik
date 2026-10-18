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
        $message = $request->validated('message');
        $apiKey = config('services.openai.key') ?: config('services.anthropic.key');

        if ($apiKey) {
            try {
                $answer = config('services.anthropic.key')
                    ? $this->askAnthropic($request->validated(), $apiKey)
                    : $this->askOpenAi($request->validated(), $apiKey);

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

        return response()->json(['answer' => $this->fallback($message)]);
    }

    private function askOpenAi(array $input, string $apiKey): string
    {
        $history = array_map(
            fn (array $item): array => ['role' => $item['role'], 'content' => $item['content']],
            $input['history'] ?? [],
        );
        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(12)
            ->post(config('services.openai.endpoint'), [
                'model' => config('services.openai.model'),
                'messages' => array_merge([
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                ], $history, [
                    ['role' => 'user', 'content' => $input['message']],
                ]),
                'temperature' => 0.4,
            ])
            ->throw()
            ->json('choices.0.message.content');

        return is_string($response) && $response !== '' ? $response : $this->fallback($input['message']);
    }

    private function askAnthropic(array $input, string $apiKey): string
    {
        $messages = array_map(
            fn (array $item): array => ['role' => $item['role'], 'content' => $item['content']],
            $input['history'] ?? [],
        );
        $messages[] = ['role' => 'user', 'content' => $input['message']];
        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
        ])
            ->acceptJson()
            ->timeout(12)
            ->post(config('services.anthropic.endpoint'), [
                'model' => config('services.anthropic.model'),
                'max_tokens' => 600,
                'system' => $this->systemPrompt(),
                'messages' => $messages,
            ])
            ->throw()
            ->json('content.0.text');

        return is_string($response) && $response !== '' ? $response : $this->fallback($input['message']);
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
