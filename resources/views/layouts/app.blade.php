<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    
    @stack('css')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Top Navbar (User Menu and Logout) -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                @auth
                <div class="d-flex ml-auto align-items-center">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown">
                            <i class="nav-icon fas fa-user"></i> {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="{{ route('logout') }}" 
                               onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">
                               <i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesión
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </nav>

        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="brand-link text-center">
                <span class="brand-text font-weight-light">REPOSITORIO INSTITUCIONAL ITSA</span>
            </a>

            <!-- Sidebar Menu -->
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link">
                                        <i class="nav-icon fas fa-sign-in-alt"></i>
                                        <p>Login</p>
                                    </a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="nav-link">
                                        <i class="nav-icon fas fa-user-plus"></i>
                                        <p>Register</p>
                                    </a>
                                </li>
                            @endif
                        @else
                            <!-- Menú para Docentes -->
                            @if (Auth::user()->hasRole('docente'))
                                <li class="nav-item">
                                    <a href="{{ route('proyectos.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-project-diagram"></i>
                                        <p>Proyectos</p>
                                    </a>
                                </li>
                            @endif

                            <!-- Menú de Estudiantes para docentes, admin y personal -->
                            @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('gestor') || Auth::user()->hasRole('docente'))
                                <li class="nav-item">
                                    <a href="{{ route('estudiantes.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-user-graduate"></i>
                                        <p>Estudiantes</p>
                                    </a>
                                </li>
                            @endif

                          <!-- Menú para Admin y Personal -->
@role(['admin', 'gestor'])
    <li class="nav-item">
        <a href="{{ route('docente-carreras.index') }}" class="nav-link">
            <i class="nav-icon fas fa-chalkboard-teacher"></i>
            <p>Docentes por Carrera</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('carreras.index') }}" class="nav-link">
            <i class="nav-icon fas fa-university"></i>
            <p>Carreras</p>
        </a>
    </li>

    <li class="nav-item has-treeview">
        <a href="#" class="nav-link">
            <i class="nav-icon fas fa-graduation-cap"></i>
            <p>
                Proyectos por Carreras 
                <i class="fas fa-angle-left right"></i>
            </p>
        </a>
        <ul class="nav nav-treeview">
            @if (isset($carreras) && $carreras instanceof \Illuminate\Support\Collection && $carreras->count())
                @foreach ($carreras as $carrera)
                    <li class="nav-item">
                        <a href="{{ route('proyectos.index', ['carrera' => $carrera->id]) }}" class="nav-link">
                            <i class=""></i>
                            <p>{{ $carrera->nombre }}</p>
                        </a>
                    </li>
                @endforeach
            @endif
        </ul>
    </li>

    <li class="nav-item">
        <a href="{{ route('tipos-proyecto.index') }}" class="nav-link">
            <i class="nav-icon fas fa-tags"></i>
            <p>Tipos de Proyecto</p>
        </a>
    </li>


@endrole

<!-- Reportes: solo admin -->
@role('admin')

    <!-- Usuarios: admin -->
    <li class="nav-item">
        <a href="{{ route('users.index') }}" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>Usuarios</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('reportes.index') }}" class="nav-link">
            <i class="nav-icon fas fa-chart-bar"></i>
            <p>Reportes</p>
        </a>
    </li>
@endrole

                        @endguest
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Main Content -->
            <div class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    
    @stack('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.worker.min.js';

        document.addEventListener("DOMContentLoaded", function () {
            const canvases = document.querySelectorAll('canvas[data-pdf-url]');
            
            canvases.forEach(canvas => {
                const url = canvas.getAttribute('data-pdf-url');
                if (!url) return;

                pdfjsLib.getDocument(url).promise
                    .then(pdf => pdf.getPage(1))
                    .then(page => {
                        const scale = 1.1;
                        const viewport = page.getViewport({ scale });

                        canvas.height = viewport.height;
                        canvas.width = viewport.width;

                        return page.render({
                            canvasContext: canvas.getContext('2d'),
                            viewport: viewport
                        });
                    })
                    .catch(error => {
                        console.error("Error al cargar el PDF:", error);
                    });
            });
        });
    </script>


</body>
</html>
