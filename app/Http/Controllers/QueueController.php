<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeEmail;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function sendSingle()
    {
        $user = [
            'name' => 'Rihan Afrizal',
            'email' => 'test@example.com'
        ];

        dispatch(new SendWelcomeEmail($user));

        return response()->json(['message' => '1 email masuk ke antrian']);
    }

    public function sendTen()
    {
        for ($i = 1; $i <= 10; $i++) {
            $user = [
                'name' => "User Ke-$i",
                'email' => "user$i@example.com"
            ];

            // Naikin delay jadi 10 detik per job
            dispatch(new SendWelcomeEmail($user))
                ->delay(now()->addSeconds($i * 10)); // 10s, 20s, 30s, dst
        }

        return response()->json(['message' => '10 email dijadwalkan (1 per 10 detik)!']);
    }
}
