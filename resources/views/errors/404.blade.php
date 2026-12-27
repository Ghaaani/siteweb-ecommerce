<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found · {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 32px 20px; background: #faf8f4 radial-gradient(circle, rgba(232, 64, 48, 0.16) 0 1.3px, transparent 1.8px) 0 0 / 12px 12px; color: #1b1a17; font-family: "Inter", "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
        main { width: 100%; max-width: 480px; padding: 40px 32px; border: 1px solid #e3dccf; border-radius: 12px; background: #fff; text-align: center; }
        img { width: 134px; height: auto; }
        h1 { margin: 24px 0 8px; font-size: 28px; letter-spacing: -0.02em; }
        p { margin: 0 0 24px; color: #5f584d; font-size: 16px; line-height: 1.5; }
        a.cta { display: inline-flex; align-items: center; min-height: 46px; padding: 0 22px; border-radius: 8px; background: #c8361f; color: #fff; font-weight: 600; text-decoration: none; }
        a.cta:hover { background: #a32b17; }
        a:focus-visible { outline: 3px solid #262262; outline-offset: 2px; }
    </style>
</head>
<body>
    <main>
        <a href="{{ url('/index') }}" aria-label="Imagin Creative store, home"><img src="{{ asset('client/img/logo/logo.png') }}" alt="Imagin Creative" width="134" height="63"></a>
        <h1>This page does not exist</h1>
        <p>The link may be old, or the product was removed.</p>
        <a class="cta" href="{{ url('/shop') }}">Browse the phones</a>
    </main>
</body>
</html>
