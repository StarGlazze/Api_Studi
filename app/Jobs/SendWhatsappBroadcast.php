<?php

namespace App\Jobs;

use App\Services\WhatsappService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsappBroadcast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $target;
    public $message;
    public $tries = 3;
    public $timeout = 60;
    public $backoff = 10;

    public function __construct($target, $message)
    {
        $this->target = $target;
        $this->message = $message;
    }

    public function handle(WhatsappService $whatsapp)
    {
        Log::info("📱 Sending WhatsApp to: {$this->target}");
        
        try {
            $result = $whatsapp->sendMessage($this->target, $this->message);
            
            if ($result['success']) {
                Log::info("✅ WhatsApp sent to: {$this->target}");
            } else {
                Log::error("❌ Failed to send WhatsApp to: {$this->target}");
                throw new \Exception("WhatsApp send failed");
            }
            
        } catch (\Exception $e) {
            Log::error("Error sending WhatsApp to {$this->target}: {$e->getMessage()}");
            throw $e; // Re-throw untuk retry
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::error("💀 WhatsApp broadcast failed totally for: {$this->target}");
    }
}