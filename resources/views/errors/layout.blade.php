<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') | Central Dental Care</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo-central-dental.jpg') }}?v=2">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f2f8fd 0%, #e6f2fc 100%);
            color: #0a2240;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .card {
            width: 100%;
            max-width: 28rem;
            background: #ffffff;
            border: 1px solid #c4dff5;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(11, 74, 139, 0.10);
            text-align: center;
        }
        .banner {
            background: linear-gradient(90deg, #0e71d4 0%, #1274d8 50%, #0ba4c5 100%);
            padding: 1.75rem 1.5rem 1.5rem;
            color: #ffffff;
        }
        .logo-wrap {
            width: 3.75rem;
            height: 3.75rem;
            margin: 0 auto 0.75rem;
            border-radius: 0.9rem;
            background: #efeceb;
            padding: 0.25rem;
            box-shadow: 0 4px 12px rgba(7, 40, 82, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 0.65rem;
        }
        .code {
            display: inline-block;
            padding: 0.2rem 0.75rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .banner h1 {
            margin: 0.65rem 0 0;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.01em;
        }
        .body {
            padding: 1.75rem 1.75rem 1.5rem;
        }
        .desc {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.6;
            color: #4b6884;
        }
        .actions {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.65rem 1.25rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #b6d4ee;
            background: #ffffff;
            color: #0d3562;
        }
        .btn-primary {
            border-color: #0e71d4;
            background: linear-gradient(90deg, #0e71d4 0%, #1274d8 50%, #0a8fb5 100%);
            color: #ffffff;
        }
        .footer {
            border-top: 1px solid #d6e8f8;
            background: #f2f8fd;
            padding: 0.85rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #4b6884;
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="banner">
            <div class="logo-wrap">
                <img src="{{ asset('logo-central-dental.jpg') }}" alt="Logo Central Dental Care">
            </div>
            <div class="code">Kode @yield('code')</div>
            <h1>@yield('title')</h1>
        </div>
        <div class="body">
            <p class="desc">@yield('message')</p>
            <div class="actions">
                <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Halaman Utama</a>
            </div>
        </div>
        <div class="footer">Central Dental Care &middot; Sistem Informasi Klinik Gigi</div>
    </main>
</body>
</html>
