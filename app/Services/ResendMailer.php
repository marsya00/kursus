<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ResendMailer
{
    protected $apiKey;
    protected $from;

    public function __construct()
    {
        $this->apiKey = env('RESEND_API_KEY');
        $this->from = env('RESEND_FROM_EMAIL');
    }

    public function send($subject, $html)
    {
        try {
            $to = env('RESEND_TO_EMAIL');

            // Validasi konfigurasi
            if (!$this->apiKey || !$this->from || !$to) {
                Log::error('Resend configuration missing', [
                    'api_key' => $this->apiKey ? 'present' : 'missing',
                    'from' => $this->from ? 'present' : 'missing',
                    'to' => $to ? 'present' : 'missing'
                ]);
                return false;
            }

            $response = Http::withToken($this->apiKey)
                ->timeout(30)
                ->post('https://api.resend.com/emails', [
                    'from' => $this->from,
                    'to' => [$to], // Resend expects array
                    'subject' => $subject,
                    'html' => $html,
                ]);

            // Log response untuk debugging
            Log::info('Resend API Response', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Resend email error: ' . $e->getMessage());
            return false;
        }
    }
}