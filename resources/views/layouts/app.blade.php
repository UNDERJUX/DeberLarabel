<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Catálogo de Jefes de Dark Souls')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: #f0f0f0;
            min-height: 100vh;
            padding-top: 8rem;
        }
        .navbar {
            background: linear-gradient(90deg, #000000 0%, #333333 100%);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ff6b6b !important;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .nav-link {
            color: #f0f0f0 !important;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: #ff6b6b !important;
        }
        .container {
            background-color: rgba(50, 50, 50, 0.8);
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
        }
        h1, h2, h3 {
            color: #ff6b6b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-primary {
            background-color: #ff6b6b;
            border-color: #ff6b6b;
        }
        .btn-primary:hover {
            background-color: #ff5252;
            border-color: #ff5252;
        }
        .table {
            color: #f0f0f0;
            border-color: #444;
        }
        .table thead {
            background-color: #000 !important;
        }
        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: rgba(255, 107, 107, 0.1);
        }
        .card {
            background-color: rgba(50, 50, 50, 0.9);
            border-color: #ff6b6b;
            color: #f0f0f0;
        }
        .card-header {
            background-color: #000;
            border-color: #ff6b6b;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('bosses.index') }}">
                🗡️ Dark Souls
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bosses.index') }}">Catálogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bosses.create') }}">Nuevo Jefe</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-dark text-center text-light py-4 mt-5">
        <div class="container">
            <p>&copy; 2026 Catálogo de Jefes de Dark Souls - Proyecto Laravel</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
