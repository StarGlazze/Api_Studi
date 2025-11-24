<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear = date('Y');

        $query = '
        query {
            Page(page: 1, perPage: 10) {
                media(
                    type: ANIME,
                    sort: POPULARITY_DESC,
                    seasonYear: ' . $currentYear . '
                ) {
                    id
                    title {
                        romaji
                        english
                    }
                    description
                    coverImage {
                        large
                    }
                    siteUrl
                    episodes
                    season
                }
            }
        }';

        $response = Http::post('https://graphql.anilist.co', [
            'query' => $query,
        ]);

        $animeList = $response->json()['data']['Page']['media'];

        return view('dashboard', compact('animeList'));
    }
}
