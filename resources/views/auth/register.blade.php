<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | M-FLIX</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center;
            padding: 24px; font-family: Arial, sans-serif; color: #f5f5f7;
            background: radial-gradient(circle at top, #19243a, #080b12 65%);
        }
        .card {
            width: 100%; max-width: 440px; padding: 36px;
            background: #111722; border: 1px solid #293448;
            border-radius: 20px; box-shadow: 0 20px 60px #0008;
        }
        .logo { font-size: 30px; font-weight: 900; letter-spacing: 2px; }
        .logo span { color: #f0b744; }
        h1 { margin: 26px 0 8px; font-size: 28px; }
        .muted { color: #a4adbd; line-height: 1.5; }
        label { display: block; margin: 17px 0 8px; font-size: 14px; }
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
        @media (max-width: 480px) { .card { padding: 25px; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="logo">M-<span>FLIX</span></div>
        <h1>Create your account</h1>
        <p class="muted">Join M-FLIX and start building your watchlist.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label for="name">Full name</label>
            <input id="name" type="text" name="name"
                   value="{{ old('name') }}" autocomplete="name" required>

            <label for="email">Email address</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" autocomplete="email" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password"
                   autocomplete="new-password" minlength="8" required>

            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation" autocomplete="new-password"
                   minlength="8" required>

            <button type="submit">Create Account</button>
        </form>

        <div class="footer">
            Already registered? <a href="{{ route('login') }}">Sign in</a>
            <p><a href="{{ url('index.html') }}">← Back to home</a></p>
        </div>
    </main>
</body>
</html>
