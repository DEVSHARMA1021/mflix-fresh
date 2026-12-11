<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Watchlist | M-FLIX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --bg: #0b0e14;
            --surface: #121720;
            --surface-raised: #171d28;
            --line: rgba(242, 239, 233, .1);
            --gold: #e8b04b;
            --teal: #3ec6b3;
            --text: #f2efe9;
            --muted: #929bad;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            line-height: 1.6;
            background:
                radial-gradient(ellipse 760px 380px at 50% -180px, rgba(232, 176, 75, .13), transparent 70%),
                radial-gradient(ellipse 580px 320px at 90% 30%, rgba(62, 198, 179, .06), transparent 70%),
                var(--bg);
        }

        a { color: var(--gold); text-decoration: none; }
        a:focus-visible, button:focus-visible { outline: 2px solid var(--teal); outline-offset: 3px; }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 10;
            border-bottom: 1px solid var(--line);
            background: rgba(11, 14, 20, .88);
            backdrop-filter: blur(16px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, .2);
        }

        .top {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;
            width: min(100% - 56px, 1360px);
            min-height: 78px;
            margin: 0 auto;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
            color: var(--text);
            font-family: "Bebas Neue", Impact, sans-serif;
            font-size: 29px;
            font-weight: 700;
            letter-spacing: 1.5px;
            line-height: 1;
        }

        .logo-mark {
            width: 32px;
            height: 32px;
            filter: drop-shadow(0 0 8px rgba(232, 176, 75, .2));
        }

        .logo-word { color: var(--text); white-space: nowrap; }
        .logo-word > span { color: var(--gold); }

        .home-link {
            padding: 8px 16px;
            border: 1px solid transparent;
            border-radius: 999px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 650;
            transition: color .18s ease, background .18s ease, border-color .18s ease;
        }

        .home-link:hover {
            color: var(--text);
            border-color: var(--line);
            background: rgba(255, 255, 255, .04);
        }

        .header-links { display: flex; align-items: center; justify-content: center; gap: 6px; }

        .signout-form { justify-self: end; }

        button {
            padding: 10px 16px;
            border: 1px solid rgba(232, 176, 75, .28);
            border-radius: 999px;
            color: var(--gold);
            background: rgba(232, 176, 75, .08);
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .18s ease, background .18s ease, border-color .18s ease;
        }

        button:hover { transform: translateY(-1px); background: rgba(232, 176, 75, .14); border-color: rgba(232, 176, 75, .48); }

        .panel {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: min(100% - 56px, 1120px);
            margin: 38px auto 72px;
            padding: clamp(24px, 4vw, 42px);
            border: 1px solid rgba(242, 239, 233, .1);
            border-radius: 20px;
            background: linear-gradient(145deg, rgba(23, 29, 40, .97), rgba(15, 19, 27, .97));
            box-shadow: 0 28px 80px rgba(0, 0, 0, .3);
        }

        .panel::before {
            position: absolute;
            z-index: -1;
            top: -170px;
            right: -120px;
            width: 360px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(ellipse, rgba(232, 176, 75, .1), transparent 70%);
            content: "";
            pointer-events: none;
        }

        .page-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 8px;
            color: var(--teal);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .page-kicker::before { width: 6px; height: 6px; border-radius: 50%; background: var(--teal); box-shadow: 0 0 9px var(--teal); content: ""; }
        h1 { margin: 0; font-family: "Bebas Neue", Impact, sans-serif; font-size: clamp(36px, 5vw, 52px); font-weight: 500; letter-spacing: .7px; line-height: 1; }
        h2 { margin: 0; font-family: "Bebas Neue", Impact, sans-serif; font-size: 28px; font-weight: 500; letter-spacing: .5px; }
        .muted { color: var(--muted); line-height: 1.7; }
        .intro { max-width: 62ch; margin: 12px 0 0; font-size: 14px; }

        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 24px; }
        .actions a {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 9px 15px;
            border: 1px solid var(--line);
            border-radius: 999px;
            color: var(--text);
            background: rgba(255, 255, 255, .025);
            font-size: 12px;
            font-weight: 650;
            transition: border-color .18s ease, color .18s ease, background .18s ease, transform .18s ease;
        }

        .actions a:hover { transform: translateY(-1px); border-color: rgba(232, 176, 75, .4); color: var(--gold); background: rgba(232, 176, 75, .06); }
        .actions a:last-child { border-color: transparent; color: #171108; background: linear-gradient(135deg, #f4c35e, var(--gold)); }
        .actions a:last-child:hover { color: #171108; box-shadow: 0 8px 20px rgba(232, 176, 75, .18); }

        .section-divider { height: 1px; margin: 32px 0 25px; border: 0; background: linear-gradient(90deg, rgba(232, 176, 75, .3), var(--line) 36%, transparent); }
        .wishlist-heading { display: flex; align-items: end; justify-content: space-between; gap: 16px; }
        #wishlistStatus { margin: 5px 0 0; font-size: 12px; }

        .wishlist-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 16px; margin-top: 20px; }
        .wishlist-card {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: linear-gradient(160deg, var(--surface-raised), #0d1118);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .wishlist-card:hover { transform: translateY(-4px); border-color: rgba(232, 176, 75, .34); box-shadow: 0 16px 32px rgba(0, 0, 0, .28); }
        .wishlist-card img { display: block; width: 100%; height: 250px; object-fit: cover; background: var(--surface-raised); }
        .wishlist-info { padding: 13px; }
        .wishlist-info h3 { overflow: hidden; margin: 0 0 5px; font-size: 14px; line-height: 1.35; text-overflow: ellipsis; white-space: nowrap; }
        .wishlist-info .muted { margin: 0; color: var(--teal); font-size: 10px; font-weight: 700; letter-spacing: .8px; }
        .wishlist-actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
        .wishlist-actions a, .wishlist-actions button { display: inline-flex; align-items: center; justify-content: center; min-height: 32px; padding: 7px 9px; border-radius: 7px; font-size: 10px; text-decoration: none; }
        .wishlist-actions a { border: 1px solid rgba(232, 176, 75, .24); color: var(--gold); background: rgba(232, 176, 75, .045); }
        .wishlist-actions button { border-color: var(--line); color: var(--muted); background: rgba(255, 255, 255, .035); }
        .wishlist-actions button:hover { border-color: rgba(232, 91, 75, .4); color: #ff9a8d; background: rgba(232, 91, 75, .08); }

        @media (max-width: 600px) {
            .top { width: calc(100% - 32px); min-height: 68px; gap: 8px; }
            .logo { gap: 8px; font-size: 25px; }
            .logo-mark { width: 28px; height: 28px; }
            .home-link { padding: 7px 10px; font-size: 12px; }
            .header-links { gap: 2px; }
            .top button { padding: 8px 11px; font-size: 11px; }
            .panel { width: calc(100% - 28px); margin: 20px auto 40px; padding: 23px 18px; border-radius: 16px; }
            .wishlist-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .wishlist-card img { height: 210px; }
            .wishlist-info { padding: 10px; }
            .wishlist-actions { gap: 6px; }
            .wishlist-actions a, .wishlist-actions button { padding: 6px 8px; font-size: 9px; }
        }

        @media (max-width: 360px) {
            .top { width: calc(100% - 24px); }
            .logo { font-size: 22px; }
            .home-link { padding-inline: 7px; }
            .top button { padding-inline: 9px; }
            .wishlist-grid { grid-template-columns: 1fr; }
            .wishlist-card img { height: 300px; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="top">
            <a class="logo" href="{{ url('index.html') }}" aria-label="M-Flix home">
                <svg class="logo-mark" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect x="1" y="6" width="30" height="20" rx="3" stroke="#E8B04B" stroke-width="2" />
                    <circle cx="6" cy="9" r="1.1" fill="#E8B04B" /><circle cx="6" cy="23" r="1.1" fill="#E8B04B" />
                    <circle cx="26" cy="9" r="1.1" fill="#E8B04B" /><circle cx="26" cy="23" r="1.1" fill="#E8B04B" />
                    <path d="M13 12L20 16L13 20V12Z" fill="#3EC6B3" />
                </svg>
                <span class="logo-word">M-<span>FLIX</span></span>
            </a>
            <nav class="header-links" aria-label="Account navigation">
                <a class="home-link" href="{{ url('index.html') }}">Home</a>
                @can('viewAdminDashboard')
                    <a class="home-link" href="{{ route('admin.dashboard') }}">Admin</a>
                @endcan
            </nav>
            <form class="signout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Sign Out</button>
            </form>
        </div>
    </header>

    <main class="panel">
        <p class="page-kicker">Your personal collection</p>
        <h1>My Watchlist</h1>
        <p class="muted intro">Welcome, {{ $user->name }}. Your saved movies and series are collected here.</p>

        <div class="actions">
            <a href="{{ url('index.html') }}">Home</a>
            <a href="{{ url('/chatbot.html') }}">Discover movies</a>
        </div>

        <hr class="section-divider">

        <div class="wishlist-heading">
            <h2>My Wishlist</h2>
            <p class="muted" id="wishlistStatus">Loading your saved movies and series...</p>
        </div>

        <div id="wishlistGrid" class="wishlist-grid"></div>
    </main>
<script>
const wishlistGrid = document.getElementById('wishlistGrid');
const wishlistStatus = document.getElementById('wishlistStatus');

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[char]);
}

async function loadWishlist() {
    wishlistStatus.textContent = 'Loading your saved movies and series...';

    try {
        const response = await fetch('/api/mflix/wishlist', {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        });

        if (!response.ok) {
            throw new Error('Could not load your wishlist.');
        }

        const items = await response.json();
        wishlistGrid.replaceChildren();

        if (!items.length) {
            wishlistStatus.textContent =
                'Your wishlist is empty. Open Discover movies and tap ♡ to save a title.';
            return;
        }

        wishlistStatus.textContent =
            `${items.length} saved ${items.length === 1 ? 'title' : 'titles'}`;

        for (const item of items) {
            const title = escapeHtml(item.title);
            const type = item.media_type === 'tv' ? 'tv' : 'movie';
            
            const posterPath = item.poster_path || '';

            const poster = posterPath
                ? `https://image.tmdb.org/t/p/w500/${posterPath.replace(/^\/+/, '')}`
                : '';


            const card = document.createElement('article');
            card.className = 'wishlist-card';

            const image = document.createElement('img');
            
image.src = poster || 'https://placehold.co/300x450/111722/F0B744?text=M-FLIX';
image.alt = `${item.title} poster`;
image.loading = 'lazy';

image.onerror = function () {
    this.onerror = null;
    this.src = 'https://placehold.co/300x450/111722/F0B744?text=Poster+Unavailable';
};

            const info = document.createElement('div');
            info.className = 'wishlist-info';
            info.innerHTML = `
                <h3>${title}</h3>
                <p class="muted">${type === 'tv' ? 'TV SERIES' : 'MOVIE'}</p>
                <div class="wishlist-actions">
                    
<a href="https://www.imdb.com/find/?q=${encodeURIComponent(item.title)}"
   target="_blank" rel="noopener noreferrer">OPEN IMDb ↗</a>

                    <button type="button" class="remove-wishlist">Remove</button>
                </div>
            `;

            info.querySelector('.remove-wishlist').addEventListener('click', async () => {
                if (!confirm(`Remove "${item.title}" from your wishlist?`)) return;

                try {
                    const csrfResponse = await fetch('/api/mflix/csrf', {
                        credentials: 'same-origin',
                        headers: { Accept: 'application/json' }
                    });

                    if (!csrfResponse.ok) {
                        throw new Error('Could not prepare the request.');
                    }

                    const { token } = await csrfResponse.json();

                    const deleteResponse = await fetch(
                        `/api/mflix/wishlist/${item.tmdb_id}/${type}`,
                        {
                            method: 'DELETE',
                            credentials: 'same-origin',
                            headers: {
                                Accept: 'application/json',
                                'X-CSRF-TOKEN': token
                            }
                        }
                    );

                    if (!deleteResponse.ok) {
                        throw new Error('Could not remove this title.');
                    }

                    await loadWishlist();
                } catch (error) {
                    alert(error.message);
                }
            });

            card.append(image, info);
            wishlistGrid.appendChild(card);
        }
    } catch (error) {
        console.error('Wishlist loading error:', error);
        wishlistStatus.textContent =
            'Could not load your wishlist. Refresh the page or sign in again.';
    }
}

loadWishlist();
</script>
</body>
</html>
