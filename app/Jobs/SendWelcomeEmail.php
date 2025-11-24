<?php

namespace App\Jobs;

use App\Mail\WelcomeMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;
    public $tries = 3; // Retry 3x
    public $timeout = 30;
    public $backoff = 10; // Tunggu 10 detik sebelum retry

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function handle()
    {
        Log::info("📧 Attempt #{$this->attempts()} - Mengirim email ke: {$this->user['email']}");
        
        try {
            Mail::to($this->user['email'])->send(new WelcomeMail($this->user));
            
            Log::info("✅ Email berhasil dikirim ke: {$this->user['email']}");
            
        } catch (\Exception $e) {
            Log::error("❌ Error untuk {$this->user['email']}: {$e->getMessage()}");
            
            // PENTING: Throw ulang biar job di-retry
            throw $e;
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::error("💀 Job gagal TOTAL untuk: {$this->user['email']} - {$exception->getMessage()}");
    }
}