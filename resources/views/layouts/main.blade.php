
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home.index') }}">Testify</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('subjects.index') }}">Предметы</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tests.index') }}">Все тесты</a>
                </li>
                <li class="nav-item">
                     <a class="nav-link" href="{{ route('results.index') }}">Результаты</a>
                </li>
                <li class="nav-item">
                @auth
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.tests.index') }}" class="nav-link">Админ-панель</a>
                @endif
                @endauth
                </li>
            </ul>

            <span class="navbar-text">
    @guest
        <a href="{{ route('login') }}" class="nav-link d-inline">Авторизация</a>
        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="nav-link d-inline ms-2">Регистрация</a>
        @endif
    @else
        <div class="dropdown d-inline">
    <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
       role="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{ Auth::user()->name }}
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
        <li>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="dropdown-item danger">Выйти</button>
            </form>
        </li>
    </ul>
</div>
    @endguest
</span>
        </div>
    </div>
</nav>
    </div>
    
    @yield('content')
</body>
</html>