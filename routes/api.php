<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/v1/ebook', function (Request $request) {
    $expected = config('medmind.api_token');
    $supplied = $request->bearerToken();

    if (! is_string($expected) || $expected === '' || $supplied === null || ! hash_equals($expected, $supplied)) {
        return response()->json(['message' => 'Unauthenticated.'], 401, [
            'WWW-Authenticate' => 'Bearer',
            'Cache-Control' => 'no-store',
        ]);
    }

    $pages = [];

    foreach (config('medmind.book_pages') as $id => $label) {
        $pages[] = [
            'id' => (string) $id,
            'label' => $label,
            'image_url' => route('ebook.image', ['filename' => $label.'.png']),
        ];
    }

    return response()->json(['data' => [
        'title' => "What's Wrong With My Brain?",
        'pages' => $pages,
        'model_url' => asset(config('medmind.model')),
        'audio_url' => asset(config('medmind.audio')),
    ]], 200, ['Cache-Control' => 'no-store']);
})->middleware('throttle:60,1');
