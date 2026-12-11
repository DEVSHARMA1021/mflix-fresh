<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WishlistController;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

$tmdbGet = function (string $path, array $params) {
    $baseUrl = rtrim(config('services.tmdb.base_url'), '/');
    $url = $baseUrl.'/'.ltrim($path, '/');

    // Let the HTTP client and system resolver handle CDN failover. Manually
    // pinning a cached TMDB IP can break when the CDN rotates its addresses.
    return Http::acceptJson()->timeout(15)->retry(2, 250)->get($url, $params);
};

Route::get('/', function (Request $request) {
    return $request->user()
        ? redirect()->to(url('index.html'))
        : redirect()->route('login');
});

// TMDB proxy
Route::get('/api/mflix/tmdb', function (Request $request) use ($tmdbGet) {
    $data = $request->validate([
        'path' => 'required|string|max:150',
        'params' => 'nullable|json',
    ]);

    $path = trim($data['path'], '/');

    $allowed = preg_match(
        '#^(search/(multi|movie|tv|keyword|person)|discover/(movie|tv)|person/\d+/combined_credits|(movie|tv)/\d+(?:/(recommendations|similar|external_ids))?)$#',
        $path
    );

    if (! $allowed) {
        return response()->json(['message' => 'Unsupported TMDB request.'], 400);
    }

    $key = config('services.tmdb.key');

    if (! $key) {
        return response()->json(['message' => 'TMDB API key is missing.'], 500);
    }

    $params = isset($data['params'])
        ? json_decode($data['params'], true)
        : [];

    $params = is_array($params) ? $params : [];
    $params['api_key'] = $key;
    $params['language'] = $params['language'] ?? 'en-US';

    try {
        $response = $tmdbGet($path, $params);
    } catch (ConnectionException $exception) {
        report($exception);

        return response()->json(['message' => 'TMDB is temporarily unreachable.'], 503);
    }

    return response()->json(
        $response->json() ?? ['message' => 'TMDB request failed.'],
        $response->status()
    );
});

// Movie-card fallback for periods when TMDB is unreachable.
Route::get('/api/mflix/titles', function (Request $request) {
    $data = $request->validate([
        'query' => 'required|string|max:200',
    ]);

    $key = config('services.omdb.key');

    if (! $key) {
        return response()->json(['message' => 'Movie search is temporarily unavailable.'], 503);
    }

    $prompt = mb_strtolower($data['query']);
    $searches = null;
    $strictTitleMatches = false;
    $intentTerms = [
        'sci-fi' => [
            'words' => ['sci-fi', 'sci fi', 'science fiction', 'space', 'alien', 'futuristic', 'mind-bending', 'mind bending'],
            'searches' => ['Interstellar', 'The Matrix', 'Arrival'],
        ],
        'horror' => [
            'words' => ['horror', 'scary', 'terrifying', 'haunted', 'nightmare'],
            'searches' => ['Get Out', 'The Conjuring', 'Hereditary'],
        ],
        'thriller' => [
            'words' => ['thriller', 'suspense', 'tense', 'psychological'],
            'searches' => ['Gone Girl', 'Prisoners', 'Shutter Island'],
        ],
        'action' => [
            'words' => ['action', 'adrenaline', 'fight', 'explosive'],
            'searches' => ['John Wick', 'Mad Max Fury Road', 'The Dark Knight'],
        ],
        'comedy' => [
            'words' => ['comedy', 'funny', 'hilarious'],
            'searches' => ['The Grand Budapest Hotel', 'Groundhog Day'],
        ],
        'romance' => [
            'words' => ['romance', 'romantic', 'date night', 'love story'],
            'searches' => ['About Time', 'Pride and Prejudice', 'Before Sunrise'],
        ],
        'animation' => [
            'words' => ['animation', 'animated', 'cartoon'],
            'searches' => ['Coco', 'Toy Story', 'Spirited Away'],
        ],
        'crime' => [
            'words' => ['crime', 'gangster', 'mafia'],
            'searches' => ['The Godfather', 'The Departed', 'Goodfellas'],
        ],
        'documentary' => [
            'words' => ['documentary', 'documentaries'],
            'searches' => ['documentary'],
        ],
        'drama' => [
            'words' => ['drama', 'emotional', 'heartbreaking'],
            'searches' => ['The Shawshank Redemption', 'Forrest Gump'],
        ],
    ];

    foreach ($intentTerms as $intent) {
        foreach ($intent['words'] as $word) {
            if (str_contains($prompt, $word)) {
                $searches = $intent['searches'];
                $strictTitleMatches = true;
                break 2;
            }
        }
    }

    if (! $searches) {
        $search = preg_replace(
            '/\b(i want|i need|give me|show me|find me|recommend|suggest|movies?|films?|please|tonight|today|to watch|something|some|best|top|highly rated)\b/i',
            ' ',
            $data['query']
        );
        $search = trim(preg_replace('/\s+/', ' ', $search));
        $searches = $search ? [$search] : [];
    }

    if (! $searches) {
        return response()->json(['results' => []]);
    }

    $matches = collect();

    foreach ($searches as $search) {
        try {
            $response = Http::acceptJson()
                ->timeout(12)
                ->get(config('services.omdb.base_url'), [
                    'apikey' => $key,
                    's' => mb_substr($search, 0, 100),
                    'type' => 'movie',
                ]);
        } catch (ConnectionException $exception) {
            report($exception);

            continue;
        }

        if ($response->successful() && $response->json('Response') === 'True') {
            $matches = $matches->concat($response->json('Search', []));
        }
    }

    $results = $matches
        ->filter(fn ($movie) => ! empty($movie['Title']))
        ->when($strictTitleMatches, function ($movies) use ($searches) {
            $targetTitles = collect($searches)->map(fn ($title) => mb_strtolower(preg_replace('/[^a-z0-9]+/i', '', $title)));

            return $movies->filter(function ($movie) use ($targetTitles) {
                $title = mb_strtolower(preg_replace('/[^a-z0-9]+/i', '', $movie['Title']));

                return $targetTitles->contains($title);
            });
        })
        ->unique(fn ($movie) => mb_strtolower(preg_replace('/[^a-z0-9]+/i', '', $movie['Title'])))
        ->take(9)
        ->map(fn ($movie) => [
            'title' => $movie['Title'],
            'release_date' => $movie['Year'] ?? '',
            'poster_url' => ($movie['Poster'] ?? 'N/A') !== 'N/A' ? $movie['Poster'] : null,
            'imdb' => ['id' => $movie['imdbID'] ?? null],
            'fallback' => true,
        ])
        ->values();

    return response()->json(['results' => $results]);
});

// IMDb rating and ID proxy
Route::get('/api/mflix/imdb/{type}/{id}', function (string $type, string $id) use ($tmdbGet) {
    abort_unless(in_array($type, ['movie', 'tv'], true), 400);
    abort_unless(ctype_digit($id), 400);

    $tmdbKey = config('services.tmdb.key');
    $omdbKey = config('services.omdb.key');

    if (! $tmdbKey || ! $omdbKey) {
        return response()->json(null);
    }

    try {
        $external = $tmdbGet("{$type}/{$id}/external_ids", ['api_key' => $tmdbKey]);
    } catch (ConnectionException $exception) {
        report($exception);

        return response()->json(null);
    }

    if (! $external->successful()) {
        return response()->json(null);
    }

    $imdbId = $external->json('imdb_id');

    if (! $imdbId) {
        return response()->json(null);
    }

    $omdb = Http::timeout(15)->get(config('services.omdb.base_url'), [
        'apikey' => $omdbKey,
        'i' => $imdbId,
    ]);

    $rating = $omdb->json('imdbRating');

    if (! $omdb->successful() || ! $rating || $rating === 'N/A') {
        return response()->json([
            'id' => $imdbId,
            'rating' => null,
        ]);
    }

    return response()->json([
        'rating' => $rating,
        'id' => $imdbId,
    ]);
});

// CSRF token for the static chatbot page
Route::get('/api/mflix/csrf', function (Request $request) {
    return response()->json([
        'token' => $request->session()->token(),
    ]);
});

Route::get('/api/mflix/session', function (Request $request) {
    return response()->json(['authenticated' => $request->user() !== null]);
});

// Login and registration
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Signed-in account and wishlist
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Signed-in account and wishlist
Route::middleware('auth')->group(function () {
    Route::middleware('can:viewAdminDashboard')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('dashboard');
            Route::patch('/users/{user}', [AdminController::class, 'update'])->name('users.update');
            Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
            Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
        });

    Route::get('/account', [AuthController::class, 'account'])
        ->name('account');

    Route::get('/watchlist', [AuthController::class, 'account'])
        ->name('watchlist');

    Route::get('/api/mflix/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist.index');

    Route::post('/api/mflix/wishlist', [WishlistController::class, 'store'])
        ->name('wishlist.store');

    Route::delete('/api/mflix/wishlist/{tmdb_id}/{media_type}', [
        WishlistController::class,
        'destroy',
    ])->whereNumber('tmdb_id')->name('wishlist.destroy');
});
