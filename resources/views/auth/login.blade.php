<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | M-FLIX</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center;
            padding: 24px; font-family: Arial, sans-serif; color: #f5f5f7;
            background: radial-gradient(circle at top, #19243a, #080b12 65%);
        }
        .card {
            width: 100%; max-width: 420px; padding: 36px;
            background: #111722; border: 1px solid #293448;
            border-radius: 20px; box-shadow: 0 20px 60px #0008;
        }
        .logo { font-size: 30px; font-weight: 900; letter-spacing: 2px; }
        .logo span { color: #f0b744; }
        h1 { margin: 26px 0 8px; font-size: 28px; }
        .muted { color: #a4adbd; line-height: 1.5; }
        label { display: block; margin: 20px 0 8px; font-size: 14px; }
        input {
            width: 100%; padding: 13px 14px; border-radius: 10px;
            border: 1px solid #354158; background: #0b1019;
            color: white; outline: none;
        }
        input:focus { border-color: #f0b744; }
        button {
            width: 100%; margin-top: 24px; padding: 14px;
            border: 0; border-radius: 10px; background: #f0b744;
            color: #111; font-weight: bold; cursor: pointer;
        }
        a { color: #f0b744; text-decoration: none; }
        .footer { margin-top: 22px; text-align: center; font-size: 14px; }
        .error { color: #ff8585; font-size: 13px; margin-top: 6px; }
        .notice { color: #7ee0bb; margin-top: 12px; }
        @media (max-width: 480px) { .card { padding: 25px; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="logo">M-<span>FLIX</span></div>
        <h1>Welcome back</h1>
        <p class="muted">Sign in to continue your cinematic journey.</p>

        @if (session('success'))
            <p class="notice">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" autocomplete="email" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                   autocomplete="current-password" required>

            <label>
                <input type="checkbox" name="remember" value="1"
                       style="width:auto; margin-right:7px;">
                Remember me
            </label>

            <button type="submit">Sign In</button>
        </form>

        <div class="footer">
            New to M-FLIX? <a href="{{ route('register') }}">Create an account</a>
        </div>
    </main>
</body>
</html>
