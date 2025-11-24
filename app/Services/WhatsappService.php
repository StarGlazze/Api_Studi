<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected $token;
    protected $url;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
        $this->url = config('services.fonnte.url');
    }

    /**
     * Kirim pesan WhatsApp
     * 
     * @param string $target Nomor tujuan (format: 628xxx)
     * @param string $message Isi pesan
     * @return array Response dari API
     */
    public function sendMessage($target, $message)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token
            ])->post($this->url, [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62', // Indonesia
            ]);

            $result = $response->json();
            
            Log::info("WhatsApp sent to {$target}", $result);
            
            return [
                'success' => $response->successful(),
                'data' => $result
            ];

        } catch (\Exception $e) {
            Log::error("WhatsApp failed: {$e->getMessage()}");
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Kirim broadcast ke banyak nomor
     * 
     * @param array $targets Array nomor tujuan
     * @param string $message Isi pesan
     * @return array Results
     */
    public function sendBroadcast(array $targets, $message)
    {
        $results = [];
        
        foreach ($targets as $target) {
            $results[] = $this->sendMessage($target, $message);
            
            // Delay 2 detik antar pesan biar gak kena limit
            sleep(2);
        }
        
        return $results;
    }
}