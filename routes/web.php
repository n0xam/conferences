<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConferenceController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

$users = [
    2 => [
        'firstname' => 'Petras',
        'lastname' => 'Petraitis',
        'birthdate' => '2013-10-12',
    ],
    35 => [
        'firstname' => 'Jonas',
        'lastname' => 'Jonaitis',
        'birthdate' => '2005-04-15',
    ],
    4 => [
        'firstname' => 'aa',
        'lastname' => 'bb',
        'birthdate' => '2025-04-15',
    ],
];

Route::get('/user/{id}', function ($id) use ($users) {

    if (Carbon::parse($users[$id]['birthdate'])->age > 13) {
        return redirect()->route('posts.index');
    }
    abort('403');
})->name('user');

$posts = [
    1 => [
        'title' => 'test straipsnis',
        'content' => 'blablabla',
        'is_new' => true,
        'authors' => [
            1 => [
                'name' => 'John',
                'surname' => 'Doe',
            ],

        ],

    ],
    2 => [
        'title' => 'test 2straipsnis',
        'content' => 'bla2blabla',
        'is_new' => false,
        'authors' => [
            1 => [
                'id' => 3,
                'name' => 'Johnny',
                'surname' => 'Doe2',
            ],
        ],
    ],
];

Route::prefix('posts')->name('posts.')->group(function () use ($posts) {

    Route::get('/', function () use ($posts) {
        $response = '';
        foreach ($posts as $post) {
            $response .= "<h3>{$post['title']}</h3><p>{$post['content']}</p>";

        }

        return $response;
    })->name('index');

    Route::get('/newest/{isNew?}', function (bool $isNew = false) use ($posts) {
        $response = '';
        foreach ($posts as $post) {
            if ($isNew) {
                if ($post['is_new']) {
                    $response .= "<h3>{$post['title']}</h3><p>{$post['content']}</p>";
                }
            } else {
                $response .= "<h3>{$post['title']}</h3><p>{$post['content']}</p>";
            }
        }

        return $response;
    })->name('newest/{isNew?}');

    Route::get('{id}', function (int $id) use ($posts) {
        if (isset($posts[$id])) {
            $post = "<h1>{$posts[$id]['title']}</h1><p>{$posts[$id]['content']}</p>";

            return $post;
        }

        return 'Post not found';
    })->name('show');

    Route::get('/author/{postId}/{authorId}', function (int $postId, int $authorId) use ($posts) {
        if (isset($posts[$postId]['authors'][$authorId])) {
            $author = $posts[$postId]['authors'][$authorId];

            return "<h3>{$posts[$postId]['title']}</h3><p>Author: {$author['name']}{$author['surname']}</p>";
        }

        return 'Record not found';
    })->name('author');
});

Route::middleware('auth')->group(function () {
    Route::resource('conferences', ConferenceController::class)->except(['index', 'show']);
});

Route::resource('conferences', ConferenceController::class)->only(['index', 'show']);
