<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 &middot; Akses Ditolak</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f8fafc;
            color: #1e293b;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 460px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            padding: 32px;
            text-align: center;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.07);
        }
        .code { font-size: 56px; font-weight: 800; color: #059669; line-height: 1; }
        h1 { margin: 16px 0 8px; font-size: 20px; }
        p { margin: 0; color: #64748b; font-size: 14px; line-height: 1.6; }
        .actions { margin-top: 24px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        a {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            background: #059669;
            color: #fff;
        }
        a.secondary { background: #fff; color: #334155; border: 1px solid #cbd5e1; }
    </style>
</head>
<body>
    <div class="card">
        <div class="code">403</div>
        <h1>Akses Ditolak</h1>
        <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
        <div class="actions">
            @auth
                <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
            @endauth
            <a href="{{ route('home') }}" class="secondary">Katalog Publik</a>
        </div>
    </div>
</body>
</html>
