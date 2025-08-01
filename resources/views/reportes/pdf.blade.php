<!DOCTYPE html>
<html>
<head>
    <title>Reportes de Proyectos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .card {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .card-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Reportes de Proyectos</h1>

    <div class="card">
        <h5 class="card-title">Proyectos Más Vistos</h5>
        <ul>
            @foreach ($masVistos as $proyecto)
                <li>{{ $proyecto->titulo }}: {{ $proyecto->contador_vistas }} vistas</li>
            @endforeach
        </ul>
    </div>

    <div class="card">
        <h5 class="card-title">Proyectos por Año</h5>
        <ul>
            @foreach ($porAno as $proyecto)
                <li>Año {{ $proyecto->year }}: {{ $proyecto->total }} proyectos</li>
            @endforeach
        </ul>
    </div>

    <div class="card">
        <h5 class="card-title">Proyectos por Carrera</h5>
        <ul>
            @foreach ($porCarrera as $proyecto)
                <li>{{ $proyecto->nombre }}: {{ $proyecto->total }} proyectos</li>
            @endforeach
        </ul>
    </div>


    </div>
</body>
</html>
