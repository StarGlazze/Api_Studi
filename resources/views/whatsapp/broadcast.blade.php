<!DOCTYPE html>
<html>
<head>
    <title>WhatsApp Broadcast</title>
    <style>
        body { font-family: Arial; max-width: 700px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; box-sizing: border-box; font-family: Arial; }
        button { background: #25D366; color: white; padding: 10px 20px; border: none; cursor: pointer; font-size: 16px; }
        button:hover { background: #128C7E; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .info-box { background: #e7f3ff; padding: 15px; border-left: 4px solid #2196F3; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>📢 WhatsApp Broadcast System</h1>

    <div class="info-box">
        <strong>ℹ️ Cara Pakai:</strong>
        <ul>
            <li>Masukkan nomor WhatsApp (format: 628xxx)</li>
            <li>Satu nomor per baris</li>
            <li>Pesan akan dikirim dengan delay 5 detik antar nomor</li>
            <li>Cek progress di terminal queue worker</li>
        </ul>
    </div>

    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/whatsapp/broadcast/send') }}">
        @csrf
        
        <div class="form-group">
            <label>📱 Nomor WhatsApp (satu per baris)</label>
            <textarea name="phones" rows="10" placeholder="628123456789&#10;628987654321&#10;628111222333" required>{{ old('phones') }}</textarea>
            <small>Format: 628xxx (kode negara 62, tanpa +)</small>
        </div>

        <div class="form-group">
            <label>💬 Pesan Broadcast</label>
            <textarea name="message" rows="6" placeholder="Tulis pesan broadcast disini..." required>{{ old('message') }}</textarea>
        </div>

        <button type="submit">📤 Kirim Broadcast via Queue</button>
    </form>

    <hr style="margin: 30px 0;">

    <p><a href="{{ url('/whatsapp/form') }}">← Kembali ke Single Message</a></p>
</body>
</html>