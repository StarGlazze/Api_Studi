<?php

namespace App\Http\Controllers;

use App\Services\WhatsappService;
use App\Jobs\SendWhatsappBroadcast;
use Illuminate\Http\Request;

class WhatsappController extends Controller
{
    protected $whatsapp;

    public function __construct(WhatsappService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    /**
     * Kirim 1 pesan WhatsApp langsung (tanpa queue)
     */
    public function sendSingle()
    {
        $target = '628123456789'; // Ganti dengan nomor lo
        $message = "Halo! Ini pesan test dari Laravel WhatsApp Integration. 🚀";

        $result = $this->whatsapp->sendMessage($target, $message);

        if ($result['success']) {
            return response()->json([
                'message' => 'WhatsApp berhasil dikirim!',
                'data' => $result['data']
            ]);
        }

        return response()->json([
            'message' => 'WhatsApp gagal dikirim',
            'error' => $result['error']
        ], 500);
    }

    /**
     * Broadcast ke 10 nomor dengan queue
     */
    /**
     * Broadcast ke 4 nomor dengan queue
     */
    public function broadcast()
    {
        // Daftar 4 nomor target
        $targets = [
            '6283189831452',
            '6289659510609',
            '6285934254899',
            '6281233598034',
        ];

        $message = "🎉 Halo! Ini adalah pesan broadcast dari sistem Laravel.\n\n" .
            "Pesan ini dikirim menggunakan Queue System untuk memastikan pengiriman yang stabil.\n\n" .
            "Terima kasih! 🚀";

        // Dispatch job dengan delay bertambah
        foreach ($targets as $index => $target) {
            dispatch(new SendWhatsappBroadcast($target, $message))
                ->delay(now()->addSeconds($index * 5)); // 5s, 10s, 15s, 20s
        }

        return response()->json([
            'message' => '4 WhatsApp broadcast dijadwalkan!',
            'info' => 'Pesan akan dikirim 1 per 5 detik (total ~20 detik)',
            'total' => count($targets),
            'targets' => $targets
        ]);
    }

    /**
     * Form input nomor & pesan
     */
    public function showForm()
    {
        return view('whatsapp.form');
    }

    /**
     * Kirim dari form
     */
    public function send(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric',
            'message' => 'required|min:5'
        ]);

        $target = $request->phone;
        $message = $request->message;

        $result = $this->whatsapp->sendMessage($target, $message);

        if ($result['success']) {
            return back()->with('success', 'WhatsApp berhasil dikirim!');
        }

        return back()->with('error', 'WhatsApp gagal dikirim: ' . ($result['error'] ?? 'Unknown error'));
    }

    /**
     * Form broadcast
     */
    public function showBroadcastForm()
    {
        return view('whatsapp.broadcast');
    }

    /**
     * Kirim broadcast dari form
     */
    public function sendBroadcast(Request $request)
    {
        $request->validate([
            'phones' => 'required',
            'message' => 'required|min:5'
        ]);

        // Parse nomor (pisah per baris)
        $phones = array_filter(array_map('trim', explode("\n", $request->phones)));
        $message = $request->message;

        // Dispatch ke queue
        foreach ($phones as $index => $phone) {
            dispatch(new SendWhatsappBroadcast($phone, $message))
                ->delay(now()->addSeconds($index * 5));
        }

        return back()->with('success', count($phones) . ' pesan WhatsApp dijadwalkan untuk dikirim!');
    }
}
