<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Repositorio de Proyectos - ITSA</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />


    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto p-6">
        <!-- Header con Logo y Título -->
        <div class="bg-green-500 p-6 rounded-lg shadow mb-6 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/descarga.png') }}" alt="Logo ITSA" class="h-12">
                <div>
                    <h1 class="text-3xl font-bold text-white primary-color">Repositorio de Proyectos</h1>
                    <p class="text-white mt-1">Encuentra y explora proyectos desarrollados por nuestros estudiantes.</p>
                </div>
            </div>
            <div>
                @if (Route::has('login'))
                    <div class="space-x-4">
                        @auth
                            <a href="{{ url('/home') }}"
                                class="bg-blue-500 text-white py-2 px-6 rounded-lg hover:bg-blue-600 transition duration-300">
                                <i class="fas fa-home mr-2"></i> Inicio
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="bg-yellow-500 text-white py-2 px-6 rounded-lg hover:bg-yellow-600 transition duration-300">
                                <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
                            </a>
                            {{-- @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="bg-gray-500 text-white py-2 px-6 rounded-lg hover:bg-gray-600 transition duration-300">
                                    <i class="fas fa-user-plus mr-2"></i> Registrarse
                                </a>
                            @endif --}}
                        @endauth
                    </div>
                @endif

            </div>

        </div>

        <!-- Contenido Principal -->
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Sidebar de Carreras --><!-- Sidebar de Carreras --><!-- Sidebar de Carreras -->
            <aside class="w-full md:w-1/4 bg-green-50 p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold text-green-600 primary-color mb-4">Carreras</h2>
                <ul class="divide-y divide-gray-200">
                    @foreach ($carreras as $carrera)
                        @php
                            $imagePath = null;

                            if ($carrera->imagen) {
                                $storageImage = 'storage/' . $carrera->imagen;
                                $publicImage = 'images/' . $carrera->imagen;

                                if (file_exists(public_path($storageImage))) {
                                    $imagePath = asset($storageImage); // Imagen subida (storage)
                                } elseif (file_exists(public_path($publicImage))) {
                                    $imagePath = asset($publicImage); // Imagen de respaldo (public/images)
                                }
                            }
                        @endphp

                        <li class="py-2 flex items-center">
                            @if ($imagePath)
                                <img src="{{ $imagePath }}" alt="Imagen de {{ $carrera->nombre }}"
                                    class="h-8 w-8 mr-4 rounded-full shadow object-cover">
                            @else
                                <div
                                    class="h-8 w-8 mr-4 flex justify-center items-center bg-gray-200 rounded-full text-xs text-gray-500">
                                    Sin
                                </div>
                            @endif

                            <a href="{{ route('welcome.index', ['carrera_id' => $carrera->id]) }}"
                                class="text-green-500 hover:underline">
                                {{ $carrera->nombre }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <!-- Filtros y Proyectos -->
            <main class="w-full md:w-3/4">
                <div class="bg-green-50 p-6 rounded-lg shadow mb-6">
                    <form method="GET" action="{{ route('welcome.index') }}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="year" class="block text-gray-700 text-sm">Año:</label>
                                <select name="year" id="year" class="border rounded p-2 text-sm w-full">
                                    <option value="">Todos</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}"
                                            @if (request('year') == $year) selected @endif>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="tipo_proyecto" class="block text-gray-700 text-sm">Tipo de Proyecto:</label>
                                <select name="tipos_proyecto" id="tipos_proyecto"
                                    class="border rounded p-2 text-sm w-full">
                                    <option value="">Todos</option>
                                    @foreach ($tipos as $key => $tipo)
                                        <option value="{{ $key }}"
                                            @if (request('tipos_proyecto') == $key) selected @endif>
                                            {{ $tipo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!--  Filtro por título o descripción -->
                        <div class="mt-4">
                            <label for="search" class="block text-gray-700 text-sm">Buscar Proyecto:</label>
                            <input type="text" name="search" id="search"
                                class="border rounded p-2 text-sm w-full" placeholder="Buscar por título o descripción"
                                value="{{ request('search') }}">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <!-- Filtro por docente -->
                            <div>
                                <label for="docente_id" class="block text-gray-700 text-sm">Docente Tutor:</label>
                                <select name="docente_id" id="docente_id" class="border rounded p-2 text-sm w-full">
                                    <option value="">Todos los docentes</option>
                                    @foreach ($docentes as $docente)
                                        <option value="{{ $docente->id }}"
                                            @if (request('docente_id') == $docente->id) selected @endif>
                                            {{ $docente->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Filtro por estudiante (buscador) -->
                            <div>
                                <label for="estudiante" class="block text-gray-700 text-sm">Buscar por
                                    Estudiante:</label>
                                <input type="text" name="estudiante" id="estudiante"
                                    class="border rounded p-2 text-sm w-full"
                                    placeholder="Nombre o apellido del estudiante" value="{{ request('estudiante') }}">
                            </div>
                        </div>

                        <div class="mt-4 text-right">
                            <button type="submit"
                                class="primary-bg text-white px-4 py-2 rounded text-sm hover:bg-green-700">
                                Buscar
                            </button>
                        </div>
                    </form>

                </div>
                @php
                    $carreraId = intval(request('carrera_id'));
                    $carreraSeleccionada = $carreras->firstWhere('id', $carreraId);
                @endphp

                @if ($carreraSeleccionada)
                    @php
                        $imagenCarrera =
                            $carreraSeleccionada->imagen &&
                            file_exists(public_path('images/' . $carreraSeleccionada->imagen))
                                ? asset('images/' . $carreraSeleccionada->imagen)
                                : null;
                    @endphp

                    <div class="mb-6 text-center">
                        @if ($imagenCarrera)
                            <img src="{{ $imagenCarrera }}" alt="Imagen de {{ $carreraSeleccionada->nombre }}"
                                class="mx-auto h-32">
                        @else
                            <div class="h-32 flex items-center justify-center text-gray-500 bg-gray-100">
                                <span class="text-sm">Sin imagen disponible</span>
                            </div>
                        @endif
                        <h2 class="text-2xl font-semibold mt-4">Proyectos de la Carrera:
                            {{ $carreraSeleccionada->nombre }}</h2>
                    </div>
                @endif


                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @if ($proyectos->count())
                        @foreach ($proyectos as $proyecto)
                            @php
                                $carrera = $carreras->firstWhere('id', $proyecto->carrera_id);

                                $carreraNombre = $carrera?->nombre ?? 'Desconocida';
                                $carreraImagen =
                                    $carrera && $carrera->imagen ? asset('images/' . $carrera->imagen) : null;

                                $coloresCarrera = [
                                    1 => 'from-blue-500 to-blue-300',
                                    2 => 'from-red-500 to-red-300',
                                    3 => 'from-green-500 to-green-300',
                                    4 => 'from-yellow-500 to-yellow-300',
                                    5 => 'from-purple-500 to-purple-300',
                                    6 => 'from-orange-500 to-orange-300',
                                    7 => 'from-pink-500 to-pink-300',
                                    8 => 'from-indigo-500 to-indigo-300',
                                    9 => 'from-teal-500 to-teal-300',
                                ];
                                $carreraColor = $coloresCarrera[$proyecto->carrera_id] ?? 'from-gray-500 to-gray-300';

                                $nombreSinExtension = pathinfo($proyecto->documento, PATHINFO_FILENAME);
                                $rutaResumen = 'storage/resumenes/' . $nombreSinExtension . '_resumen.pdf';
                            @endphp

                            <div class="p-6 border rounded-xl bg-white shadow-lg relative overflow-hidden">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br {{ $carreraColor }} opacity-20 rounded-xl">
                                </div>

                                @if ($carreraImagen)
                                    <div
                                        class="h-40 w-full flex justify-center items-center bg-white rounded-lg border-4 border-white shadow-md relative z-10 overflow-hidden">
                                        <img src="{{ $carreraImagen }}" alt="Imagen de la Carrera"
                                            class="max-h-full max-w-full object-contain" />
                                    </div>
                                @else
                                    <div
                                        class="h-40 w-full flex items-center justify-center bg-gray-200 text-gray-500 rounded-lg border-4 border-white shadow-md relative z-10">
                                        <span class="text-sm">Sin imagen</span>
                                    </div>
                                @endif


                                <div class="relative z-10 mt-4">
                                    <h3 class="text-xl font-bold text-gray-900 font-serif">{{ $proyecto->titulo }}
                                    </h3>
                                    <p class="text-gray-600 font-sans">👨‍🎓 <span class="font-semibold">Autor:
                                            @if ($proyecto->estudiante)
                                                {{ $proyecto->estudiante->primer_apellido }}
                                                {{ $proyecto->estudiante->segundo_apellido }}
                                                {{ $proyecto->estudiante->nombre }}
                                            @else
                                                Sin autor registrado
                                            @endif
                                        </span></p>

                                    <p class="text-gray-600 font-sans">
                                        🎓 <span class="font-semibold">{{ $carreraNombre }}</span></p>
                                    <p class="text-gray-600 font-sans">
                                        📌 <span class="font-semibold">
                                            {{ $proyecto->tipoProyecto->nombre ?? 'Sin tipo definido' }}
                                        </span>
                                    </p>
                                    <a href="{{ route('proyecto.ver', ['id' => $proyecto->id]) }}" target="_blank"
                                        class="inline-block mt-3 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition">
                                        <i class="fas fa-file-pdf"></i> Ver Ficha Resumen
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-gray-700 col-span-full text-center text-lg">No hay proyectos disponibles.</p>
                    @endif
                </div>

                <div class="mt-6">
                    {{ $proyectos->links() }}
                </div>


            </main>
        </div>
    </div>
</body>

</html>
