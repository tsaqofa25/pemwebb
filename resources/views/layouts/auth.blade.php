<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Traventure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/traventure.css') }}" rel="stylesheet">
</head>
<body class="auth-bg">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="auth-card card shadow-lg border-0 @yield('card_size')">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <a href="{{ route('beranda') }}">
                        <img src="{{ asset('images/logo-traventure.png') }}" alt="Traventure" class="auth-logo">
                    </a>
                </div>
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
