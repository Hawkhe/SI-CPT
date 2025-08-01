@extends('layouts.app')

@section('template_title', 'Reportes')

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-4">Reportes de Proyectos</h1>

    <div class="text-center mb-4">
        <a href="{{ route('reportes.pdf') }}" class="btn btn-primary">
            <i class="fas fa-download"></i> Descargar PDF
        </a>
    </div>

    <div class="row">
        <div class="col-12 mb-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-center">Proyectos Más Vistos</h5>
                    <div class="chart-container" style="height: 400px; position: relative;">
                        <canvas id="masVistosChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mb-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-center">Proyectos por Año</h5>
                    <div class="chart-container" style="height: 400px; position: relative;">
                        <canvas id="proyectosPorAnoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mb-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-center">Proyectos Publicados por Carrera</h5>
                    <div class="chart-container" style="height: 400px; position: relative;">
                        <canvas id="publicadosPorCarreraChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico de Proyectos por Tipo de Proyecto -->
        <div class="col-12 mb-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-center">Proyectos por Tipo</h5>
                    <div class="chart-container" style="height: 400px; position: relative;">
                        <canvas id="proyectosPorTipoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Configuración común para los gráficos
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                mode: 'index',
                intersect: false,
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    };

    // Gráfico de Proyectos Más Vistos
    const ctx1 = document.getElementById('masVistosChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: @json($masVistos->pluck('titulo')),
            datasets: [{
                label: 'Vistas',
                data: @json($masVistos->pluck('contador_vistas')),
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            ...chartOptions,
            indexAxis: 'y', // Hacer el gráfico horizontal
            elements: {
                bar: {
                    borderWidth: 2,
                }
            },
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                },
                title: {
                    display: true,
                    text: 'Proyectos más vistos'
                }
            }
        }
    });

    // Gráfico de Proyectos por Año
    const ctx2 = document.getElementById('proyectosPorAnoChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: @json($porAno->pluck('year')),
            datasets: [{
                label: 'Proyectos por año',
                data: @json($porAno->pluck('total')),
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                fill: true,
                tension: 0.1,
                borderWidth: 2
            }]
        },
        options: {
            ...chartOptions,
            plugins: {
                title: {
                    display: true,
                    text: 'Evolución de proyectos por año'
                }
            }
        }
    });


    // Gráfico de Proyectos Publicados por Carrera
    const ctx4 = document.getElementById('publicadosPorCarreraChart').getContext('2d');
    new Chart(ctx4, {
        type: 'doughnut',
        data: {
            labels: @json($publicadosPorCarrera->pluck('nombre')),
            data: @json($publicadosPorCarrera->pluck('total')),
            datasets: [{
                label: 'Proyectos Publicados',
                data: @json($publicadosPorCarrera->pluck('total')),
                backgroundColor: [
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            ...chartOptions,
            plugins: {
                title: {
                    display: true,
                    text: 'Proyectos publicados por carrera'
                }
            }
        }
    });

    // Gráfico de Proyectos por Tipo
    const ctx5 = document.getElementById('proyectosPorTipoChart').getContext('2d');
    new Chart(ctx5, {
        type: 'bar',
        data: {
            labels: @json($porTipo->pluck('nombre')),
            data: @json($porTipo->pluck('total')),
            datasets: [{
                label: 'Proyectos por Tipo',
                data: @json($porTipo->pluck('total')),
                backgroundColor: 'rgba(153, 102, 255, 0.6)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            ...chartOptions,
            plugins: {
                title: {
                    display: true,
                    text: 'Cantidad de proyectos por tipo'
                }
            }
        }
    });

</script>
@endsection