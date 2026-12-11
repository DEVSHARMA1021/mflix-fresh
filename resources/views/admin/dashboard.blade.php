<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | M-FLIX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: dark; --bg:#0b0e14; --surface:#121720; --raised:#171d28; --line:rgba(242,239,233,.1); --gold:#e8b04b; --teal:#3ec6b3; --text:#f2efe9; --muted:#929bad; }
        *,*::before,*::after{box-sizing:border-box}
        body{min-height:100vh;margin:0;color:var(--text);font-family:Inter,"Segoe UI",Arial,sans-serif;line-height:1.6;background:radial-gradient(ellipse 760px 380px at 50% -180px,rgba(232,176,75,.13),transparent 70%),radial-gradient(ellipse 580px 320px at 90% 30%,rgba(62,198,179,.06),transparent 70%),var(--bg)}
        a{color:inherit;text-decoration:none}
        a:focus-visible,button:focus-visible{outline:2px solid var(--teal);outline-offset:3px}
        .site-header{position:sticky;top:0;z-index:10;border-bottom:1px solid var(--line);background:rgba(11,14,20,.88);backdrop-filter:blur(16px);box-shadow:0 12px 32px rgba(0,0,0,.2)}
        .top{display:flex;align-items:center;justify-content:space-between;gap:20px;width:min(100% - 56px,1360px);min-height:78px;margin:0 auto}
        .logo{display:inline-flex;align-items:center;gap:10px;color:var(--text);font-family:"Bebas Neue",Impact,sans-serif;font-size:29px;letter-spacing:1.5px;line-height:1;white-space:nowrap}
        .logo-mark{width:32px;height:32px;filter:drop-shadow(0 0 8px rgba(232,176,75,.2))}
        .logo-word{color:var(--text)} .logo-word>span{color:var(--gold)}
        .header-actions{display:flex;align-items:center;gap:8px}
        .header-link,.logout-button{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:9px 15px;border:1px solid var(--line);border-radius:999px;color:var(--muted);background:rgba(255,255,255,.025);font:700 12px Inter,"Segoe UI",sans-serif;transition:transform .18s ease,border-color .18s ease,color .18s ease,background .18s ease;cursor:pointer}
        .header-link:hover{border-color:rgba(232,176,75,.35);color:var(--gold);background:rgba(232,176,75,.06)}
        .logout-button{border-color:rgba(232,176,75,.28);color:var(--gold);background:rgba(232,176,75,.08)}
        .logout-button:hover{transform:translateY(-1px);background:rgba(232,176,75,.14)}
        .dashboard{width:min(100% - 56px,1200px);margin:38px auto 72px}
        .intro-panel{position:relative;isolation:isolate;overflow:hidden;padding:clamp(24px,4vw,40px);border:1px solid var(--line);border-radius:20px;background:linear-gradient(145deg,rgba(23,29,40,.97),rgba(15,19,27,.97));box-shadow:0 28px 80px rgba(0,0,0,.3)}
        .intro-panel::before{position:absolute;z-index:-1;top:-170px;right:-120px;width:360px;height:260px;border-radius:50%;background:radial-gradient(ellipse,rgba(232,176,75,.1),transparent 70%);content:""}
        .kicker{display:inline-flex;align-items:center;gap:8px;margin:0 0 8px;color:var(--teal);font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase}
        .kicker::before{width:6px;height:6px;border-radius:50%;background:var(--teal);box-shadow:0 0 9px var(--teal);content:""}
        h1,h2{font-family:"Bebas Neue",Impact,sans-serif;font-weight:500;letter-spacing:.6px;line-height:1}
        h1{margin:0;font-size:clamp(38px,5vw,54px)} h2{margin:0;font-size:30px}
        .intro-copy{margin:12px 0 0;color:var(--muted);font-size:14px}
        .stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px;margin-top:18px}
        .stat-card{min-height:128px;padding:18px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(155deg,rgba(23,29,40,.92),rgba(15,19,27,.95))}
        .stat-label{display:block;color:var(--muted);font-size:11px;font-weight:650;letter-spacing:.7px;text-transform:uppercase}
        .stat-value{display:block;margin-top:10px;color:var(--gold);font-family:"Bebas Neue",Impact,sans-serif;font-size:36px;line-height:1}
        .stat-note{display:block;margin-top:7px;color:var(--muted);font-size:10px}
        .users-panel{margin-top:20px;padding:clamp(20px,3vw,32px);border:1px solid var(--line);border-radius:18px;background:rgba(18,23,32,.84);box-shadow:0 20px 50px rgba(0,0,0,.16)}
        .section-heading{display:flex;align-items:end;justify-content:space-between;gap:16px;margin-bottom:18px}
        .section-heading p{margin:5px 0 0;color:var(--muted);font-size:12px}
        .table-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:12px}
        table{width:100%;border-collapse:collapse;text-align:left;white-space:nowrap}
        th,td{padding:13px 16px;border-bottom:1px solid var(--line)}
        th{color:var(--muted);background:rgba(255,255,255,.025);font-size:10px;letter-spacing:.8px;text-transform:uppercase}
        td{font-size:12px} tbody tr:last-child td{border-bottom:0} tbody tr:hover{background:rgba(255,255,255,.02)}
        .user-name{font-weight:650}.user-email{color:var(--muted)}
        .manage-input{width:100%;min-width:125px;padding:8px 10px;border:1px solid var(--line);border-radius:8px;color:var(--text);background:rgba(255,255,255,.035);font:500 12px Inter,"Segoe UI",sans-serif}
        .manage-input:focus{outline:2px solid rgba(62,198,179,.55);outline-offset:1px}
        .role{display:inline-flex;align-items:center;padding:4px 8px;border:1px solid var(--line);border-radius:999px;color:var(--muted);font-size:9px;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
        .role-admin{border-color:rgba(62,198,179,.3);color:var(--teal);background:rgba(62,198,179,.07)}
        .action-stack{display:flex;align-items:center;gap:7px}
        .action-button{display:inline-flex;align-items:center;justify-content:center;min-height:34px;padding:7px 10px;border:1px solid rgba(62,198,179,.25);border-radius:8px;color:var(--teal);background:rgba(62,198,179,.07);font:700 10px Inter,"Segoe UI",sans-serif;cursor:pointer}
        .action-button:hover{background:rgba(62,198,179,.14)}
        .action-secondary{border-color:var(--line);color:var(--muted);background:rgba(255,255,255,.025)}
        .action-danger{border-color:rgba(240,93,93,.28);color:#ff9292;background:rgba(240,93,93,.07)}
        .action-danger:hover{background:rgba(240,93,93,.15)}
        .notice{margin:16px 0 0;padding:11px 14px;border:1px solid rgba(62,198,179,.24);border-radius:10px;color:var(--teal);background:rgba(62,198,179,.06);font-size:12px}
        .notice-error{border-color:rgba(232,176,75,.3);color:var(--gold);background:rgba(232,176,75,.06)}
        .search-form{display:flex;gap:8px;width:min(100%,420px)}
        .search-form .manage-input{min-width:0}
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .empty-state{padding:24px;text-align:center;color:var(--muted)}
        .pagination{display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:16px;color:var(--muted);font-size:11px}
        .pagination a,.pagination span{padding:7px 11px;border:1px solid var(--line);border-radius:999px}
        .pagination a{color:var(--gold);background:rgba(232,176,75,.05)}
        .pagination .disabled{opacity:.4}
        @media(max-width:1000px){.stats{grid-template-columns:repeat(3,minmax(0,1fr))}}
        @media(max-width:640px){.top,.dashboard{width:calc(100% - 28px)}.top{min-height:68px;gap:10px}.logo{gap:8px;font-size:25px}.logo-mark{width:28px;height:28px}.header-actions{gap:5px}.header-link,.logout-button{min-height:36px;padding:7px 10px;font-size:10px}.dashboard{margin:20px auto 40px}.stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.stat-card{min-height:108px;padding:14px}.stat-value{font-size:31px}.section-heading{align-items:flex-start;flex-direction:column}.search-form{width:100%}}
        @media(max-width:360px){.top,.dashboard{width:calc(100% - 20px)}.logo{font-size:22px}.header-link,.logout-button{padding-inline:8px}.stats{grid-template-columns:1fr 1fr}}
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
            <nav class="header-actions" aria-label="Admin navigation">
                <a class="header-link" href="{{ route('watchlist') }}">My Watchlist</a>
                <a class="header-link" href="{{ url('index.html') }}">Home</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Sign Out</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <section class="intro-panel" aria-labelledby="dashboard-title">
            <p class="kicker">M-Flix control room</p>
            <h1 id="dashboard-title">Admin Dashboard</h1>
            <p class="intro-copy">Welcome, {{ auth()->user()->name }}. Here is a current snapshot of your community and saved titles.</p>
        </section>

        <section class="stats" aria-label="Site statistics">
            <article class="stat-card"><span class="stat-label">Registered users</span><strong class="stat-value">{{ number_format($totalUsers) }}</strong><span class="stat-note">All accounts</span></article>
            <article class="stat-card"><span class="stat-label">New this month</span><strong class="stat-value">{{ number_format($newUsersThisMonth) }}</strong><span class="stat-note">Since {{ now()->startOfMonth()->format('M j') }}</span></article>
            <article class="stat-card"><span class="stat-label">Administrators</span><strong class="stat-value">{{ number_format($adminUsers) }}</strong><span class="stat-note">Privileged accounts</span></article>
            <article class="stat-card"><span class="stat-label">Movies saved</span><strong class="stat-value">{{ number_format($savedMovies) }}</strong><span class="stat-note">Across all watchlists</span></article>
            <article class="stat-card"><span class="stat-label">Series saved</span><strong class="stat-value">{{ number_format($savedSeries) }}</strong><span class="stat-note">Across all watchlists</span></article>
        </section>

        <section class="users-panel" aria-labelledby="users-title">
            <div class="section-heading">
                <div>
                    <p class="kicker">Accounts</p>
                    <h2 id="users-title">Registered users</h2>
                </div>
                <form class="search-form" method="GET" action="{{ route('admin.dashboard') }}" role="search">
                    <label class="sr-only" for="user-search">Search users by name or email</label>
                    <input class="manage-input" id="user-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search name or email">
                    <button class="action-button" type="submit">Search</button>
                </form>
            </div>
            @if (session('status'))
                <p class="notice" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="notice notice-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <p class="intro-copy">{{ number_format($users->total()) }} accounts · newest first · your own account is excluded.</p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Joined</th><th scope="col">Role</th><th scope="col">Manage</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td><input class="manage-input" type="text" name="name" value="{{ $user->name }}" maxlength="100" required aria-label="Name for {{ $user->email }}" form="update-user-{{ $user->id }}"></td>
                                <td><input class="manage-input" type="email" name="email" value="{{ $user->email }}" maxlength="255" required aria-label="Email for {{ $user->name }}" form="update-user-{{ $user->id }}"></td>
                                <td>{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                                <td><span class="role {{ $user->is_admin ? 'role-admin' : '' }}">{{ $user->is_admin ? 'Admin' : 'User' }}</span></td>
                                <td>
                                    <form id="update-user-{{ $user->id }}" method="POST" action="{{ route('admin.users.update', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                    </form>
                                    <div class="action-stack">
                                        <button class="action-button" type="submit" form="update-user-{{ $user->id }}">Save</button>
                                        <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_admin" value="{{ $user->is_admin ? '0' : '1' }}">
                                            <button class="action-button action-secondary" type="submit">{{ $user->is_admin ? 'Make user' : 'Make admin' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Remove this account and its watchlist? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="action-button action-danger" type="submit">Remove</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty-state" colspan="5">No matching accounts found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <nav class="pagination" aria-label="User list pages">
                    @if ($users->onFirstPage())
                        <span class="disabled" aria-disabled="true">Previous</span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}">Previous</a>
                    @endif
                    <span>Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}">Next</a>
                    @else
                        <span class="disabled" aria-disabled="true">Next</span>
                    @endif
                </nav>
            @endif
        </section>
    </main>
</body>
</html>
