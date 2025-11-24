@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="row justify-content-center" data-aos="fade-up">
        <div class="col-md-5">
            <div class="card shadow-sm p-4">
                <h2 class="mb-4 text-center">Login</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="/login" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email"
                            required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <hr>

                <a href="{{ route('google.redirect') }}" class="btn btn-outline-danger w-100 mb-3">Login dengan Google</a>

                <p class="text-center mb-0">
                    Belum punya akun? <a href="/register">Register</a>
                </p>
            </div>
        </div>
    </div>
@endsection
