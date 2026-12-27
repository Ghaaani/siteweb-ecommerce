<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('client/img/logo/logo.png') }}">
    <style>
        :root {
            --ecom-bg: #faf8f4;
            --ecom-surface: #ffffff;
            --ecom-ink: #1b1a17;
            --ecom-muted: #5f584d;
            --ecom-line: #e9e2d6;
            --ecom-primary: #262262;
            --ecom-accent: #c8361f;
            --ecom-radius: 14px;
            --ecom-radius-sm: 10px;
            --ecom-shadow-md: 0 14px 34px rgba(27, 26, 23, 0.12);
            --ecom-font: "Inter", "Segoe UI", "Helvetica Neue", Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        body {
            font-family: var(--ecom-font);
            background: var(--ecom-bg);
            color: var(--ecom-ink);
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
            background-image: radial-gradient(circle, rgba(232, 64, 48, 0.16) 0 1.3px, transparent 1.8px);
            background-size: 12px 12px;
        }
        .card {
            background: var(--ecom-surface);
            border: 1px solid var(--ecom-line);
            border-radius: 20px;
            box-shadow: var(--ecom-shadow-md);
            width: 100%;
            max-width: 440px;
            padding: 40px 36px 32px;
            animation: rise 0.6s cubic-bezier(0.22,1,0.36,1) both;
        }
        @keyframes rise { from { opacity:0; transform: translateY(24px);} to { opacity:1; transform: translateY(0);} }
        .brand { display:flex; align-items:center; gap:12px; justify-content:center; margin-bottom: 24px; }
        .brand img { width: 134px; height: auto; }
        .brand-name { font-size: 19px; font-weight: 700; letter-spacing:-0.01em; }
        h1 { text-align:center; font-size: 24px; margin: 0 0 6px; }
        p.subtitle { text-align:center; color: var(--ecom-muted); font-size: 14.5px; margin: 0 0 26px; }
        label { display:block; font-size:13px; font-weight:600; margin-bottom:7px; }
        input {
            width:100%; font-family:var(--ecom-font); font-size:15px; padding:12px 14px; margin-bottom:18px;
            border:1.5px solid var(--ecom-line); border-radius: var(--ecom-radius-sm); background:#fff; color:var(--ecom-ink); transition:border-color .25s ease, box-shadow .25s ease; }
        input:focus { outline:none; border-color:var(--ecom-primary); box-shadow: 0 0 0 4px rgba(38, 34, 98, 0.16); }
        input::placeholder { color: #a49c8d; }
        .row { display:flex; gap:14px; }
        .row > div { flex:1; }
        button {
            width:100%; font-family:var(--ecom-font); font-size:15px; font-weight:600; padding:14px;
            border:none; border-radius:8px; background:var(--ecom-accent); color:#fff; cursor:pointer;
            transition: transform .25s cubic-bezier(.22,1,.36,1), background .25s ease, box-shadow .25s ease;
        }
        button:hover { background: #a32b17; transform: translateY(-2px); box-shadow: var(--ecom-shadow-md); }
        button:active { transform: translateY(0) scale(.98); }
        .links { display:flex; justify-content:space-between; align-items:center; margin-top:20px; font-size:13.5px; }
        .links a { color: var(--ecom-primary); text-decoration: none; font-weight: 500; }
        .error { background: rgba(179,55,47,.08); border: 1px solid rgba(179,55,47,.25); color: var(--ecom-danger); font-size:13.5px; padding:11px 14px; border-radius:8px; margin-bottom: 18px; }
        .hint { margin-top: 22px; padding:12px 14px; background: rgba(38, 34, 98, 0.06); border-radius: var(--ecom-radius-sm); font-size:12.5px; color: var(--ecom-muted); text-align:center; }
        .links a { display: inline-flex; align-items: center; min-height: 44px; }
        .remember { min-height: 32px; }
        .remember input { width: 20px; height: 20px; }
        a:focus-visible, button:focus-visible { outline: 3px solid var(--ecom-primary); outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { *, *::before { animation: none !important; transition: none !important; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <img src="{{ asset('client/img/logo/logo.png') }}" alt="Imagin Creative">
        </div>
        <h1>Create your account</h1>
        <p class="subtitle">Join the store to track orders and save your address.</p>

        @error('name') <div class="error">{{ $message }}</div> @enderror
        @error('email') <div class="error">{{ $message }}</div> @enderror
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <form method="POST" action="{{ url('/register') }}">
            @csrf
            <label for="name">Full name</label>
            <input id="name" name="name" type="text" required placeholder="John Doe" autocomplete="name" spellcheck="false" autofocus>

            <label for="email">Email address</label>
            <input id="email" name="email" type="email" required placeholder="you@example.com" autocomplete="email" spellcheck="false" inputmode="email">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="8" placeholder="At least 8 characters" autocomplete="new-password">

            <label for="password-confirm">Confirm password</label>
            <input id="password-confirm" name="password_confirmation" type="password" required placeholder="Repeat the password" autocomplete="new-password">

            <button type="submit">Create account</button>
        </form>

        <div class="links">
            <a href="{{ url('/login') }}">Already have an account? Sign in</a>
            <a class="muted" href="{{ url('/index') }}">Back to the shop</a>
        </div>
        <p class="hint">All orders are private to your account.</p>
    </main>
</body>
</html>
