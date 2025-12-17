{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - 404</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/assets/favicon.png') }}" />
    <style>
        :root { --primary: #0d6efd; --text: #1f2937; --muted: #6b7280; --bg: #ffffff; --card: #f9fafb; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji"; color: var(--text); background: var(--bg); }
        .container { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { width: 100%; max-width: 640px; background: var(--card); border: 1px solid #e5e7eb; border-radius: 12px; padding: 32px; text-align: center; }
        .code { display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 56px; line-height: 1; color: var(--primary); }
        h1 { margin: 8px 0 12px; font-size: 28px; }
        p { margin: 0 0 24px; color: var(--muted); }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; }
        .btn { display: inline-block; padding: 10px 16px; border-radius: 8px; text-decoration: none; border: 1px solid #e5e7eb; color: var(--text); background: #fff; transition: all .15s ease-in-out; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(0,0,0,.06); }
        .btn.primary { background: var(--primary); color: #fff; border-color: var(--primary); }
        .hint { margin-top: 16px; font-size: 12px; color: var(--muted); }
    </style>
    <meta name="robots" content="noindex">
</head>
<body>
<div class="container">
    <div class="card" role="alert" aria-live="polite">
        <div class="code" aria-hidden="true">404</div>
        <h1>Page not found</h1>
        <p>The page you are looking for may have been moved, deleted, or never existed.</p>
        <div class="actions">
            <a class="btn primary" href="{{ url('/') }}">Go to homepage</a>
            <a class="btn" href="javascript:history.back()">Go back</a>
        </div>
        <div class="hint">Error code: 404</div>
    </div>

    <!-- Preload image assets to avoid layout shift if your layout swaps in later -->
    <link rel="preload" as="image" href="/public/assets/images/logo.png">
</div>
</body>
</html> --}}


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - 404</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
   <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
   <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
   <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
   <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
    <!-- <style>
        :root { --primary: #0d6efd; --text: #1f2937; --muted: #6b7280; --bg: #ffffff; --card: #f9fafb; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji"; color: var(--text); background: var(--bg); }
        .container { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { width: 100%; max-width: 640px; background: var(--card); border: 1px solid #e5e7eb; border-radius: 12px; padding: 32px; text-align: center; }
        .code { display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 56px; line-height: 1; color: var(--primary); }
        h1 { margin: 8px 0 12px; font-size: 28px; }
        p { margin: 0 0 24px; color: var(--muted); }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; }
        .btn { display: inline-block; padding: 10px 16px; border-radius: 8px; text-decoration: none; border: 1px solid #e5e7eb; color: var(--text); background: #fff; transition: all .15s ease-in-out; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(0,0,0,.06); }
        .btn.primary { background: var(--primary); color: #fff; border-color: var(--primary); }
        .hint { margin-top: 16px; font-size: 12px; color: var(--muted); }
    </style> -->
    <meta name="robots" content="noindex">
</head>
<body>
<div class="container">
    <div class="card__wrapp">
      <div class="card" role="alert" aria-live="polite">
        <div class="code" aria-hidden="true">404</div>
        <h1 class="spacing__16">Page not found</h1>
        <p class="spacing__16">The page you are looking for may have been moved, deleted, or never existed.</p>
        <div class="actions spacing__16">
            <a class="btn primary" href="{{ url('/') }}">Go to homepage</a>
            <a class="btn" href="javascript:history.back()">Go back</a>
        </div>
        <div class="hint spacing__16">Error code: 404</div>
      </div>
   </div>

    <!-- Preload image assets to avoid layout shift if your layout swaps in later -->
    <link rel="preload" as="image" href="{{ asset('frontend/assets/images/logo.png') }}">
</div>
</body>
</html>
