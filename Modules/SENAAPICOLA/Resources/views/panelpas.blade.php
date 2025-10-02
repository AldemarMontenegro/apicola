@extends('senaapicola::layouts.masterpas')

@section('styles')
<style>
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
        margin: 20px 0;
    }

    .small-box {
        margin-bottom: 20px;
    }

    .card {
        margin-bottom: 20px;
        box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
    }

    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }

    .table-responsive {
        max-height: 300px;
        overflow-y: auto;
    }
    
    .production-table {
        font-size: 0.9rem;
    }
    
    .production-table th {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        font-weight: 600;
        text-align: center;
    }
    
    .production-table td {
        vertical-align: middle;
    }
    
    .production-badge {
        font-size: 0.8rem;
        padding: 0.4rem 0.6rem;
    }
    
    .chart-container {
        position: relative;
        height: 250px;
        width: 100%;
        margin: 20px 0;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Graficas de Producción Apícola</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <!-- Tarjetas de resumen -->
        <div class="row">
            <div class="col-lg-6 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['totalProduction'] }} botellas (375 mililitros)</h3>
                        <p>Total Producción</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-honey-jar"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['totalApiaries'] }}</h3>
                        <p>Apiarios Registrados</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-bee"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficas -->
        <div class="row">
            <!-- Gráfica 1: Producción por Mes -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-line mr-1"></i>
                            @if(isset($viewType) && $viewType === 'annual')
                                Producción Anual por Apiario
                            @else
                                Producción por Período y Apiario
                            @endif
                        </h3>
                    </div>
                    <div class="card-body">
                        @if(!isset($viewType) || $viewType !== 'annual')
                        <!-- Vista por Período -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <form method="GET" action="{{ route('senaapicola.intern.dashboard') }}" class="row align-items-end">
                                    <div class="col-md-3">
                                        <label for="start_date" class="form-label">Fecha de Inicio:</label>
                                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date', date('Y-m-01')) }}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="end_date" class="form-label">Fecha de Fin:</label>
                                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date', date('Y-m-t')) }}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="apiary_id" class="form-label">Apiario (Opcional):</label>
                                        <select name="apiary_id" id="apiary_id" class="form-control">
                                            <option value="">Todos los Apiarios</option>
                                            @foreach($apiaries ?? [] as $apiary)
                                                <option value="{{ $apiary->id }}" {{ request('apiary_id') == $apiary->id ? 'selected' : '' }}>
                                                    {{ $apiary->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search me-2"></i>Actualizar Gráfica
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Botón para Gráfica Anual -->
                        <div class="row mb-3">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('senaapicola.intern.dashboard') }}?view=annual" class="btn btn-success btn-lg">
                                    <i class="fas fa-calendar-alt me-2"></i>Gráfica Anual
                                </a>
                                <small class="d-block text-muted mt-2">Ver producción del año completo por meses</small>
                            </div>
                        </div>
                        
                        <!-- Resumen del período seleccionado -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <strong>Período seleccionado:</strong> 
                                    {{ \Carbon\Carbon::parse(request('start_date', date('Y-m-01')))->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse(request('end_date', date('Y-m-t')))->format('d/m/Y') }}
                                    @if(request('apiary_id'))
                                        | <strong>Apiario:</strong> {{ $apiaries->firstWhere('id', request('apiary_id'))->name ?? 'N/A' }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        @else
                        <!-- Vista Anual -->
                        <div class="row mb-3">
                            <div class="col-md-12 text-center">
                                <div class="alert alert-success">
                                    <h5 class="mb-2"><i class="fas fa-calendar-alt me-2"></i>Vista Anual - Producción por Meses</h5>
                                    <p class="mb-2">Mostrando producción del año <strong>{{ $year ?? date('Y') }}</strong></p>
                                    @if(request('apiary_id'))
                                        <p class="mb-0">Filtrado por: <strong>{{ $apiaries->firstWhere('id', request('apiary_id'))->name ?? 'N/A' }}</strong></p>
                                    @endif
                                </div>
                                
                                <!-- Botón para volver a vista de período -->
                                <a href="{{ route('senaapicola.intern.dashboard') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-calendar-day me-2"></i>Vista por Período
                                </a>
                                <small class="d-block text-muted mt-2">Volver a selección de fechas personalizadas</small>
                            </div>
                        </div>
                        @endif
                        
                        <div class="chart-container">
                            <canvas id="chart1"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráfica 2: Producción Total por Apiario -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-pie mr-1"></i>
                            Producción Total por Apiario
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="chart2"></canvas>
                        </div>
                        
                        <!-- Tabla de producción por apiario -->
                        <div class="mt-3">
                            <h6 class="text-center mb-3">Detalle de Producción</h6>
                            <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                                <table class="table table-sm table-bordered production-table">
                                    <thead>
                                        <tr>
                                            <th>Apiario</th>
                                            <th>Producción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($donutData as $apiaryName => $production)
                                        <tr>
                                            <td><strong>{{ $apiaryName }}</strong></td>
                                            <td class="text-center">
                                                <span class="badge bg-primary production-badge">{{ number_format($production) }} botellas</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</section>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Iniciando gráficas...');

        // ==========================
        // Recibir datos dinámicos desde Laravel
        // ==========================
        const lineData = @json($lineData);
        const donutData = @json($donutData);

        // ==========================
        // Gráfica 1: Producción por Período y Apiario (Línea)
        // ==========================
        const ctx1 = document.getElementById('chart1');
        if (ctx1) {
            new Chart(ctx1, {
                type: 'line',
                data: lineData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                                            plugins: {
                            title: {
                                display: true,
                                text: @if(isset($viewType) && $viewType === 'annual') 'Producción Anual por Apiario' @else 'Producción por Período y Apiario' @endif
                            },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y + ' botellas';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Producción (botellas de 375ml)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Fecha'
                            }
                        }
                    }
                }
            });
        }

        // ==========================
        // Gráfica 2: Producción Total por Apiario (Dona)
        // ==========================
        const ctx2 = document.getElementById('chart2');
        if (ctx2) {
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(donutData),
                    datasets: [{
                        data: Object.values(donutData),
                        backgroundColor: ['#39B54A', '#ffc107', '#17a2b8', '#dc3545', '#6f42c1', '#fd7e14', '#20c997', '#e83e8c']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Producción Total por Apiario'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `${label}: ${value.toLocaleString()} botellas (${percentage}%)`;
                                }
                            }
                        },
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const value = data.datasets[0].data[i];
                                            return {
                                                text: `${label}: ${value.toLocaleString()} botellas`,
                                                fillStyle: data.datasets[0].backgroundColor[i],
                                                strokeStyle: data.datasets[0].backgroundColor[i],
                                                pointStyle: 'circle',
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        }
                    }
                }
            });
        }




        console.log('Gráficas creadas exitosamente');
    });
</script>

@endsection