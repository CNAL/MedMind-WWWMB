<?php

use App\Services\BookImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');
Route::view('/tutorial', 'tutorial')->name('tutorial');

Route::get('/ebook/images/{filename}', function (string $filename, Request $request, BookImages $images) {
    $allowed = array_map(fn (string $label) => $label.'.png', config('medmind.book_pages'));
    abort_unless(in_array($filename, $allowed, true), 404);

    $response = response()->file($images->path($filename), [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'public, no-cache',
        'X-Content-Type-Options' => 'nosniff',
    ]);
    $response->setAutoEtag();
    $response->isNotModified($request);

    return $response;
})->name('ebook.image');

Route::get('/ebook', function (Request $request) {
    $pages = config('medmind.book_pages');
    $requestedPage = $request->query('page', 'cover');
    $page = is_string($requestedPage) && array_key_exists($requestedPage, $pages)
        ? $requestedPage
        : 'cover';
    $keys = array_map('strval', array_keys($pages));
    $index = array_search($page, $keys, true);

    return view('ebook', [
        'pages' => $pages,
        'page' => $page,
        'position' => $index + 1,
        'previous' => $keys[$index - 1] ?? null,
        'next' => $keys[$index + 1] ?? null,
    ]);
})->name('ebook');
