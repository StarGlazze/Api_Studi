@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="mb-3" data-aos="fade-down">Dashboard</h1>
    <p class="lead" data-aos="fade-left">Welcome, {{ auth()->user()->name }}!</p>

    <h2 class="fw-bold mt-4" data-aos="fade-up">Top 10 Popular Anime {{ date('Y') }}</h2>
    <p class="text-muted" data-aos="fade-up" data-aos-delay="100">Data diambil dari AniList GraphQL API</p>

    <div class="row mt-4">
        @foreach ($animeList as $anime)
            <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card shadow h-100">
                    <img src="{{ $anime['coverImage']['large'] }}" class="card-img-top"
                        style="height: 320px; object-fit: cover;">

                    <div class="card-body d-flex flex-column position-relative">
                        <h5 class="card-title fw-bold">
                            {{ $anime['title']['english'] ?? $anime['title']['romaji'] }}
                        </h5>

                        <span class="badge bg-primary mb-2 align-self-start">
                            {{ $anime['season'] ?? 'UNKNOWN' }} {{ date('Y') }}
                        </span>

                        <p class="card-text small text-muted description-text overflow-hidden" style="max-height: 70px;"
                            data-aos="fade-up">
                            {!! $anime['description'] !!}
                        </p>
                        <button class="btn btn-link btn-sm p-0 mt-1 toggle-description-button" type="button"
                            data-aos="fade-up" data-aos-delay="50">
                            Show more
                        </button>

                        <div class="full-description position-absolute bg-white p-3 border rounded shadow-sm"
                            style="top: 0; left: 0; right: 0; bottom: 0; overflow-y: auto; display: none; z-index: 10;">
                            {!! $anime['description'] !!}
                            <button class="btn btn-link btn-sm p-0 mt-2 d-block ms-auto full-description-close"
                                type="button">Close</button>
                        </div>

                        <a href="{{ $anime['siteUrl'] }}" target="_blank"
                            class="btn btn-outline-primary w-100 btn-sm mt-auto">
                            View on AniList
                        </a>
                    </div>

                    <div class="card-footer text-muted small">
                        Episodes: {{ $anime['episodes'] ?? 'N/A' }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-description-button').forEach(button => {
                button.addEventListener('click', () => {
                    const parent = button.closest('.position-relative');
                    const shortDesc = parent.querySelector('.description-text');
                    const fullDesc = parent.querySelector('.full-description');

                    // Show full description overlay and hide short
                    fullDesc.style.display = 'block';
                    shortDesc.style.display = 'none';
                    button.style.display = 'none';
                });
            });

            document.querySelectorAll('.full-description-close').forEach(button => {
                button.addEventListener('click', () => {
                    const fullDesc = button.closest('.full-description');
                    const parent = fullDesc.closest('.position-relative');
                    const shortDesc = parent.querySelector('.description-text');
                    const toggleBtn = parent.querySelector('.toggle-description-button');

                    // Hide full description overlay and show short
                    fullDesc.style.display = 'none';
                    shortDesc.style.display = 'block';
                    toggleBtn.style.display = 'inline-block';
                });
            });
        });
    </script>
@endsection
