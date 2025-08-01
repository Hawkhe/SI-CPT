<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen del Proyecto</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            line-height: 1.6;
            margin: 40px;
            color: #333;
        }

        header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            width: 80px;
            height: auto;
            margin-right: 15px;
        }

        .title {
            flex: 1;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            color: #007bff;
        }

        .content {
            margin-top: 20px;
            text-align: justify;
        }

        footer {
            position: absolute;
            bottom: 40px;
            left: 40px;
            right: 40px;
            font-size: 11px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>

    <header>
        <img src="{{ public_path('images/descarga.png') }}" class="logo" alt="Logo ITSA">
        <div class="title">Resumen del Proyecto de Titulación</div>
    </header>

    <div class="content">
        <p>{!! nl2br(e($resumen)) !!}</p>
    </div>

    <footer>
        Instituto Tecnológico Superior de {{ config('app.name') }} - {{ now()->year }}
    </footer>

</body>
</html>
