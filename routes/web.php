<?php


use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Typesense\Client;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/search', function (Client $client) {

    $query = request('q', '*');

    $searchParams = [
        'q' => $query,
        'query_by' => 'title',
        //'facet_by' => 'authors',
    ];

    $results = $client->collections['books']->documents->search($searchParams);

    $results = collect($results['hits'])->pluck('highlights')->flatten(1)->pluck('snippet');


    return Inertia::render('Search/Index', [
        'results' => $results
    ]);
});

Route::get('/instant-search', function (Client $client) {

    $query = request('q', '*');

    $searchParams = [
        'q' => $query,
        'query_by' => 'title',
        //'facet_by' => 'authors',
    ];

    $results = $client->collections['books']->documents->search($searchParams);

    $results = collect($results['hits'])->pluck('highlights')->flatten(1)->pluck('snippet');


    return Inertia::render('Search/Instant', [
        'results' => $results
    ]);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
