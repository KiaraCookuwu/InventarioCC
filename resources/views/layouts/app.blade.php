<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Centro de Cómputo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f0f4f8;
            color: #334e68;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px); /* Efecto cristal */
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .nav-btn {
            color: #627d98;
            font-weight: 500;
            border-radius: 20px;
            padding: 8px 20px;
            margin: 0 5px;
            transition: all 0.3s ease;
        }
        .nav-btn:hover {
            background-color: #d9e2ec;
            color: #102a43;
        }

        .glass-container {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.05);
            padding: 2rem;
            margin-top: 2rem;
        }

        .table-custom {
            background: transparent;
        }
        .table-custom th {
            border-bottom: 2px solid #bcccdc;
            color: #486581;
            font-weight: 600;
        }
        .table-custom td {
            border-bottom: 1px solid rgba(188, 204, 220, 0.4);
            vertical-align: middle;
        }

        .btn-soft {
            background-color: #9fb3c8;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-soft:hover {
            background-color: #829ab1;
            color: white;
            transform: translateY(-2px);
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #bcccdc;
            border-radius: 12px;
            padding: 12px;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(159, 179, 200, 0.25);
            border-color: #9fb3c8;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top py-3">
        <div class="container d-flex justify-content-center">
            <div class="d-flex gap-3">
                <a href="{{ route('equipos.index') }}" class="nav-link nav-btn text-decoration-none">📦 Equipos</a>
                <a href="{{ route('ubicaciones.index') }}" class="nav-link nav-btn text-decoration-none">📍 Ubicaciones</a>
                <a href="{{ route('mantenimientos.index') }}" class="nav-link nav-btn text-decoration-none">🔧 Mantenimientos</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="glass-container">
            @yield('content')
        </div>
    </div>

</body>
</html>