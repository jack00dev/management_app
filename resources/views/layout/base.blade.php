<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Système d'authentification | Gestion</title>
    <link rel="stylesheet" href="{{URL::asset('css/style.css')}}">
    <link rel="stylesheet" href="{{URL::asset('bootstrap/css/bootstrap.css')}}">
</head>

<body>
    <nav class="top-tiny-bar">
        <ul class="nav justify-content-center">
            @if (Auth::check())
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('profile') }}">
                        Profil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('categories.index') }}">
                        Catégories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        Produits
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}">
                        Déconnexion
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('home') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        Connexion
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('registration') }}">
                        Inscription
                    </a>
                </li>
            @endif
        </ul>
    </nav>
    @yield('content')
    <script src="bootstrap/js/bootstrap.js"></script>
</body>

</html>
