<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen del Proyecto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            color: #333;
        }
        .details {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Resumen del Proyecto: {{ $proyecto->titulo }}</h1>

    <div class="details">
        <p><strong>Descripción:</strong> {{ $proyecto->descripcion }}</p>
        <p><strong>Estudiante:</strong> {{ $proyecto->estudiante_nombre }}</p>
        <p><strong>Carrera:</strong> {{ $proyecto->carrera->nombre }}</p>
        <p><strong>Docente Tutor:</strong> {{ $proyecto->docenteTutor->name }}</p>
        
        <!-- Puedes agregar más detalles aquí -->
    </div>
</body>
</html>
