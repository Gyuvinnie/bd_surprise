<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class MusicController extends Controller
{
    /**
     * Return the curated playlist for the birthday.
     * Replace these with real audio file URLs or Spotify embed IDs.
     */
    public function index(): JsonResponse
    {
        $playlist = [
            [
                'id'      => 1,
                'title'   => 'Happy Birthday to You',
                'artist'  => 'Vintage Orchestra',
                'cover'   => '/images/music/cover1.jpg',
                // Use a public-domain / licensed audio URL:
                'src'     => '/audio/happy-birthday.mp3',
                'duration'=> '2:45',
            ],
            [
                'id'      => 2,
                'title'   => 'La Vie en Rose',
                'artist'  => 'Édith Piaf',
                'cover'   => '/images/music/cover2.jpg',
                'src'     => '/audio/la-vie-en-rose.mp3',
                'duration'=> '3:08',
            ],
            [
                'id'      => 3,
                'title'   => 'What a Wonderful World',
                'artist'  => 'Louis Armstrong',
                'cover'   => '/images/music/cover3.jpg',
                'src'     => '/audio/wonderful-world.mp3',
                'duration'=> '2:19',
            ],
            [
                'id'      => 4,
                'title'   => 'Fly Me to the Moon',
                'artist'  => 'Frank Sinatra',
                'cover'   => '/images/music/cover4.jpg',
                'src'     => '/audio/fly-me-to-the-moon.mp3',
                'duration'=> '2:28',
            ],
            [
                'id'      => 5,
                'title'   => 'At Last',
                'artist'  => 'Etta James',
                'cover'   => '/images/music/cover5.jpg',
                'src'     => '/audio/at-last.mp3',
                'duration'=> '3:02',
            ],
        ];

        return response()->json([
            'success' => true,
            'data'    => $playlist,
        ]);
    }
}