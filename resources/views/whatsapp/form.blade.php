@extends('layouts.app')

@section('title', 'Kirim WhatsApp')

@section('content')
<div class="row justify-content-center" data-aos="fade-up">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">

            <h1 class="mb-4 text-center">📱 Kirim WhatsApp</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ url('/whatsapp/send') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor WhatsApp (format: 628xxx)</label>
                    <input type="text" id="phone" name="phone" class="form-control" placeholder="628123456789" value="{{ old('phone') }}" required>
                    <small class="text-muted">Gunakan kode negara 62 untuk Indonesia, tanpa +</small>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Pesan</label>
                    <textarea id="message" name="message" rows="5" class="form-control" placeholder="Tulis pesan disini..." required>{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success w-100">📤 Kirim WhatsApp</button>
            </form>
        </div>
    </div>
</div>
@endsection
