<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Новости Удмуртии')</title>

    <!-- Scripts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('public/css/app.css') }}" rel="stylesheet">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <style>
        .navbar-brand img {
            height: 40px;
            background: #fff;
            border-radius: 8px;
            padding: 0;
            margin-right: 10px;
            display: block;
            object-fit: contain;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
        }
        .accent { color: #e31e24; }
        .news-card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .news-card .card-img-top {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .news-card .card-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .news-card .card-text {
            flex-grow: 1;
        }
        .news-card .btn {
            margin-top: auto;
            align-self: flex-start;
        }
    </style>
</head>
<body>
<div id="app">
    <nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('public/img/logo18.jpeg') }}" alt="Логотип">
                <span>Новости <span class="accent">Удмуртии</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Left Side Of Navbar -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/categories') }}">Категории</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/districts') }}">Новости по районам</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">О нас</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/contacts') }}">Контакты</a></li>
                </ul>
                <form method="GET" action="{{ url('/') }}" class="d-flex me-3">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control"
                               placeholder="Поиск новостей..." value="{{ request('search') }}">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    @if(request('search'))
                        <a href="{{ url('/') }}" class="btn btn-sm btn-outline-danger ms-2">Убрать</a>
                    @endif
                </form>
                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ms-auto">
                    <!-- Authentication Links -->
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Вход</a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
                            </li>
                        @endif
                    @else
                        @if(auth()->user()->is_admin)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/admin') }}">Панель админа</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('lk.index') }}">{{ Auth::user()->name }}</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

</div>
</body>
</html>
