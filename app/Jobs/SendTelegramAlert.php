<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramAlert implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $pesan,
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (! $token || ! $chatId) {
            Log::warning('Telegram belum dikonfigurasi.');

            return;
        }

        $response = Http::connectTimeout(2)
            ->timeout(8)
            ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $this->pesan,
            ]);

        if (! $response->successful() || $response->json('ok') !== true) {
            Log::error('Telegram menolak peringatan sensor.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }
}
