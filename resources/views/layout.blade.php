<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeriesHub - Твій гід у світі серіалів</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #ffffff; }
        .navbar { background-color: #1f1f1f !important; border-bottom: 2px solid #e50914; }
        .card { background-color: #1f1f1f; color: white; border: none; transition: 0.3s; }
        .card:hover { transform: scale(1.02); }
        .btn-primary { background-color: #e50914; border: none; }
        .btn-primary:hover { background-color: #b20710; }
        .text-muted { color: #b3b3b3 !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="/">SERIES HUB</a>
            <div class="navbar-nav ms-auto">
                @guest
                    <a class="nav-link" href="{{ route('login') }}">Вхід</a>
                    <a class="nav-link" href="{{ route('register') }}">Реєстрація</a>
                @else
                    <span class="nav-link text-light">Привіт, {{ Auth::user()->name }}!</span>
                    <a class="nav-link" href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                       Вийти
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                @endguest
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
    <footer class="mt-5 py-4 border-top border-secondary text-center text-muted small">
    <div class="container">
        <p class="mb-0">
            📊 Статистика SeriesHub: 
            <span class="text-light mx-2">📺 Серіалів: {{ $totalSeries ?? 0 }}</span> | 
            <span class="text-light mx-2">🔔 Анонсів: {{ $totalNews ?? 0 }}</span> | 
            <span class="text-light mx-2">⭐ Сер. рейтинг: {{ $siteRating ?? '0.0' }}</span>
        </p>
        <p class="mt-2 text-uppercase fw-bold" style="letter-spacing: 2px; color: #e50914;">© 2026 SeriesHub Project</p>
    </div>
</footer>
</body>
</html>