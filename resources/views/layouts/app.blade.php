<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Emmanuel Kitunsa Kakunka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { padding-top: 70px; background-color: #f8f9fa; }
        .navbar { background-color: #2c3e50 !important; }
        .navbar-brand, .nav-link { color: white !important; }
        .nav-link:hover { color: #3498db !important; }
        footer { background-color: #2c3e50; color: white; padding: 25px 0; margin-top: 80px; }
        .hero-section { background: linear-gradient(135deg, #2c3e50, #3498db); color: white; padding: 80px 0; border-radius: 10px; margin-bottom: 40px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Portfolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('skills') }}">Compétences</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects') }}">Projets</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="text-center">
        <div class="container">
            <p>&copy; {{ date('Y') }} Emmanuel Kitunsa Kakunka</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>