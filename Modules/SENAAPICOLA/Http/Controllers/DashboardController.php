<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\SENAAPICOLA\Entities\ProductionMonitoring;
use Modules\SENAAPICOLA\Entities\Apiary;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Verificar si se quiere ver la gráfica anual
        $viewType = request('view');
        
        if ($viewType === 'annual') {
            return $this->showAnnualView();
        }
        
        // Obtener fechas del request o usar valores por defecto
        $startDate = request('start_date', date('Y-m-01')); // Primer día del mes actual
        $endDate = request('end_date', date('Y-m-t')); // Último día del mes actual
        $apiaryId = request('apiary_id'); // Apiario específico (opcional)
        
        // ============================
        //  Estadísticas principales
        // ============================
        // Query base para producción
        $productionQuery = ProductionMonitoring::where('action', 'entry')
            ->whereBetween('date', [$startDate, $endDate]);
            
        // Filtrar por apiario si se especifica
        if ($apiaryId) {
            $productionQuery->where('apiary_id', $apiaryId);
        }
        
        // Total producción del período seleccionado
        $totalProduction = $productionQuery->sum('quantity');

        // Total apiarios registrados
        $totalApiaries = Apiary::count();

        // Promedio de producción del período seleccionado
        $periodProductions = $productionQuery->avg('quantity');
        $averagePeriod = round($periodProductions ?? 0, 1);

        $stats = [
            'totalProduction' => $totalProduction,
            'totalApiaries'   => $totalApiaries,
            'averagePeriod'   => $averagePeriod
        ];

        // ============================
        //  Datos para gráficas
        // ============================

        // Generar etiquetas de fechas para el período seleccionado
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        // Crear array de fechas entre start y end
        $dateLabels = [];
        $current = $start->copy();
        while ($current <= $end) {
            $dateLabels[] = $current->format('d/m');
            $current->addDay();
        }

        $lineData = [
            'labels' => $dateLabels,
            'datasets' => []
        ];

        // Paleta de colores
        $colors = [
            '#39B54A', // verde
            '#ffc107', // amarillo
            '#17a2b8', // azul turquesa
            '#dc3545', // rojo
            '#6f42c1', // morado
            '#fd7e14', // naranja
        ];
        $colorIndex = 0;

        // Obtener apiarios (todos o uno específico)
        $apiaries = $apiaryId ? Apiary::where('id', $apiaryId)->get() : Apiary::all();

        // Recorrer apiarios y sumar producción por día
        foreach ($apiaries as $apiary) {
            $dailyData = ProductionMonitoring::select(
                DB::raw('DATE(date) as day'),
                DB::raw('SUM(quantity) as total')
            )
                ->where('apiary_id', $apiary->id)
                ->where('action', 'entry')
                ->whereBetween('date', [$startDate, $endDate])
                ->groupBy('day')
                ->pluck('total', 'day');

            // Crear array de datos para cada día del período
            $data = [];
            $current = $start->copy();
            while ($current <= $end) {
                $dayKey = $current->format('Y-m-d');
                $data[] = $dailyData[$dayKey] ?? 0;
                $current->addDay();
            }

            // Asignar color
            $color = $colors[$colorIndex % count($colors)];
            $colorIndex++;

            $lineData['datasets'][] = [
                'label' => $apiary->name,
                'data' => $data,
                'borderWidth' => 2,
                'borderColor' => $color,
                'backgroundColor' => $color . '20', // mismo color con transparencia
                'tension' => 0.4,
                'fill' => false,
            ];
        }

        // Gráfica de dona -> distribución por tipo de producto
        // Producción total por apiario en el período seleccionado
        $donutData = ProductionMonitoring::where('action', 'entry')
            ->whereBetween('date', [$startDate, $endDate])
            ->select('apiary_id', DB::raw('SUM(quantity) as total'))
            ->groupBy('apiary_id')
            ->with('apiary') // si tienes relación en el modelo
            ->get()
            ->mapWithKeys(function ($row) {
                return [$row->apiary->name => $row->total];
            });


        // ============================
        //  Retorno a la vista
        // ============================
        return view('senaapicola::welcome', [
            'stats'     => $stats,
            'lineData'  => $lineData,
            'donutData' => $donutData,
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'apiaryId'  => $apiaryId,
            'apiaries'  => Apiary::all(), // Pasar todos los apiarios para el dropdown
            'viewType'  => 'period' // Indicar que es vista de período
        ]);
    }
    
    /**
     * Mostrar vista anual con producción por meses
     */
    private function showAnnualView()
    {
        $year = (int) request('year', date('Y'));
        $apiaryId = request('apiary_id'); // Apiario específico (opcional)
        
        // ============================
        //  Estadísticas principales
        // ============================
        // Query base para producción anual
        $productionQuery = ProductionMonitoring::where('action', 'entry')
            ->whereYear('date', $year);
            
        // Filtrar por apiario si se especifica
        if ($apiaryId) {
            $productionQuery->where('apiary_id', $apiaryId);
        }
        
        // Total producción del año
        $totalProduction = $productionQuery->sum('quantity');

        // Total apiarios registrados
        $totalApiaries = Apiary::count();

        // Promedio de producción mensual del año
        $monthlyProductions = $productionQuery->avg('quantity');
        $averageMonthly = round($monthlyProductions ?? 0, 1);

        $stats = [
            'totalProduction' => $totalProduction,
            'totalApiaries'   => $totalApiaries,
            'averageMonthly'  => $averageMonthly
        ];

        // ============================
        //  Datos para gráficas anuales
        // ============================

        // Etiquetas de meses (Ene-Dic)
        $months = collect(range(1, 12))->map(function ($m) {
            return Carbon::create()->month($m)->format('M');
        });

        $lineData = [
            'labels' => $months,
            'datasets' => []
        ];

        // Paleta de colores
        $colors = [
            '#39B54A', // verde
            '#ffc107', // amarillo
            '#17a2b8', // azul turquesa
            '#dc3545', // rojo
            '#6f42c1', // morado
            '#fd7e14', // naranja
            '#20c997', // verde agua
            '#e83e8c'  // rosa
        ];
        $colorIndex = 0;

        // Obtener apiarios (todos o uno específico)
        $apiaries = $apiaryId ? Apiary::where('id', $apiaryId)->get() : Apiary::all();

        // Recorrer apiarios y sumar producción por mes
        foreach ($apiaries as $apiary) {
            $monthlyData = ProductionMonitoring::select(
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(quantity) as total')
            )
                ->where('apiary_id', $apiary->id)
                ->where('action', 'entry')
                ->whereYear('date', $year)
                ->groupBy('month')
                ->pluck('total', 'month');

            $data = [];
            for ($i = 1; $i <= 12; $i++) {
                $data[] = $monthlyData[$i] ?? 0;
            }

            // Asignar color
            $color = $colors[$colorIndex % count($colors)];
            $colorIndex++;

            $lineData['datasets'][] = [
                'label' => $apiary->name,
                'data' => $data,
                'borderWidth' => 2,
                'borderColor' => $color,
                'backgroundColor' => $color . '20', // mismo color con transparencia
                'tension' => 0.4,
                'fill' => false,
            ];
        }

        // Gráfica de dona -> distribución por tipo de producto
        // Producción total por apiario en el año
        $donutData = ProductionMonitoring::where('action', 'entry')
            ->whereYear('date', $year)
            ->select('apiary_id', DB::raw('SUM(quantity) as total'))
            ->groupBy('apiary_id')
            ->with('apiary')
            ->get()
            ->mapWithKeys(function ($row) {
                return [$row->apiary->name => $row->total];
            });

        // ============================
        //  Retorno a la vista
        // ============================
        return view('senaapicola::welcome', [
            'stats'     => $stats,
            'lineData'  => $lineData,
            'donutData' => $donutData,
            'year'      => $year,
            'apiaryId'  => $apiaryId,
            'apiaries'  => Apiary::all(),
            'viewType'  => 'annual' // Indicar que es vista anual
        ]);
    }

    // removed intern method (reverted per request)
    
    /**
     * Dashboard para pasantes (solo lectura)
     */
    public function internDashboard()
    {
        // Verificar si se quiere ver la gráfica anual
        $viewType = request('view');
        
        if ($viewType === 'annual') {
            return $this->internAnnualView();
        }
        
        // Vista por período (por defecto)
        $startDate = request('start_date', date('Y-m-01'));
        $endDate = request('end_date', date('Y-m-t'));
        $apiaryId = request('apiary_id');
        
        \Log::info('Dashboard de pasante iniciado para período: ' . $startDate . ' - ' . $endDate);
        
        // Query base para producción
        $productionQuery = ProductionMonitoring::where('action', 'entry')
            ->whereBetween('date', [$startDate, $endDate]);
            
        // Filtrar por apiario si se especifica
        if ($apiaryId) {
            $productionQuery->where('apiary_id', $apiaryId);
        }
        
        // Estadísticas básicas para pasantes
        $totalProduction = $productionQuery->sum('quantity');
        $totalApiaries = Apiary::count();
        
        \Log::info('Estadísticas calculadas - Producción: ' . $totalProduction . ', Apiarios: ' . $totalApiaries);
        
        // Generar etiquetas de fechas para el período seleccionado
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        // Crear array de fechas entre start y end
        $dateLabels = [];
        $current = $start->copy();
        while ($current <= $end) {
            $dateLabels[] = $current->format('d/m');
            $current->addDay();
        }

        $lineData = [
            'labels' => $dateLabels,
            'datasets' => []
        ];

        // Paleta de colores
        $colors = ['#39B54A', '#ffc107', '#17a2b8', '#dc3545', '#6f42c1', '#fd7e14'];
        $colorIndex = 0;

        // Obtener apiarios (todos o uno específico)
        $apiaries = $apiaryId ? Apiary::where('id', $apiaryId)->get() : Apiary::all();

        // Recorrer apiarios y sumar producción por día
        foreach ($apiaries as $apiary) {
            $dailyData = ProductionMonitoring::select(
                DB::raw('DATE(date) as day'),
                DB::raw('SUM(quantity) as total')
            )
                ->where('apiary_id', $apiary->id)
                ->where('action', 'entry')
                ->whereBetween('date', [$startDate, $endDate])
                ->groupBy('day')
                ->pluck('total', 'day');

            // Crear array de datos para cada día del período
            $data = [];
            $current = $start->copy();
            while ($current <= $end) {
                $dayKey = $current->format('Y-m-d');
                $data[] = $dailyData[$dayKey] ?? 0;
                $current->addDay();
            }

            // Asignar color
            $color = $colors[$colorIndex % count($colors)];
            $colorIndex++;

            $lineData['datasets'][] = [
                'label' => $apiary->name,
                'data' => $data,
                'borderWidth' => 2,
                'borderColor' => $color,
                'backgroundColor' => $color . '20',
                'tension' => 0.4,
                'fill' => false,
            ];
        }

        // Gráfica de dona - Producción total por apiario en el período seleccionado
        $donutData = ProductionMonitoring::where('action', 'entry')
            ->whereBetween('date', [$startDate, $endDate])
            ->select('apiary_id', DB::raw('SUM(quantity) as total'))
            ->groupBy('apiary_id')
            ->with('apiary')
            ->get()
            ->mapWithKeys(function ($row) {
                return [$row->apiary->name => $row->total];
            })
            ->toArray();

        \Log::info('Datos de gráficas preparados - LineData: ' . json_encode($lineData));
        \Log::info('Datos de gráficas preparados - DonutData: ' . json_encode($donutData));
        
        $viewData = [
            'stats' => [
                'totalProduction' => $totalProduction,
                'totalApiaries' => $totalApiaries
            ],
            'lineData' => $lineData,
            'donutData' => $donutData,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'apiaryId' => $apiaryId,
            'apiaries' => Apiary::all(),
            'viewType' => 'period'
        ];
        
        \Log::info('Datos enviados a la vista: ' . json_encode($viewData));
        
        return view('senaapicola::panelpas', $viewData);
    }
    
    /**
     * Vista anual para pasantes
     */
    private function internAnnualView()
    {
        $year = (int) request('year', date('Y'));
        $apiaryId = request('apiary_id');
        
        \Log::info('Vista anual de pasante iniciada para año: ' . $year);
        
        // Query base para producción anual
        $productionQuery = ProductionMonitoring::where('action', 'entry')
            ->whereYear('date', $year);
            
        // Filtrar por apiario si se especifica
        if ($apiaryId) {
            $productionQuery->where('apiary_id', $apiaryId);
        }
        
        // Estadísticas básicas para pasantes
        $totalProduction = $productionQuery->sum('quantity');
        $totalApiaries = Apiary::count();
        
        \Log::info('Estadísticas anuales calculadas - Producción: ' . $totalProduction . ', Apiarios: ' . $totalApiaries);
        
        // Etiquetas de meses (Ene-Dic)
        $months = collect(range(1, 12))->map(function ($m) {
            return Carbon::create()->month($m)->format('M');
        });

        $lineData = [
            'labels' => $months,
            'datasets' => []
        ];

        // Paleta de colores
        $colors = ['#39B54A', '#ffc107', '#17a2b8', '#dc3545', '#6f42c1', '#fd7e14', '#20c997', '#e83e8c'];
        $colorIndex = 0;

        // Obtener apiarios (todos o uno específico)
        $apiaries = $apiaryId ? Apiary::where('id', $apiaryId)->get() : Apiary::all();

        // Recorrer apiarios y sumar producción por mes
        foreach ($apiaries as $apiary) {
            $monthlyData = ProductionMonitoring::select(
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(quantity) as total')
            )
                ->where('apiary_id', $apiary->id)
                ->where('action', 'entry')
                ->whereYear('date', $year)
                ->groupBy('month')
                ->pluck('total', 'month');

            $data = [];
            for ($i = 1; $i <= 12; $i++) {
                $data[] = $monthlyData[$i] ?? 0;
            }

            // Asignar color
            $color = $colors[$colorIndex % count($colors)];
            $colorIndex++;

            $lineData['datasets'][] = [
                'label' => $apiary->name,
                'data' => $data,
                'borderWidth' => 2,
                'borderColor' => $color,
                'backgroundColor' => $color . '20',
                'tension' => 0.4,
                'fill' => false,
            ];
        }

        // Gráfica de dona - Producción total por apiario en el año
        $donutData = ProductionMonitoring::where('action', 'entry')
            ->whereYear('date', $year)
            ->select('apiary_id', DB::raw('SUM(quantity) as total'))
            ->groupBy('apiary_id')
            ->with('apiary')
            ->get()
            ->mapWithKeys(function ($row) {
                return [$row->apiary->name => $row->total];
            })
            ->toArray();

        \Log::info('Datos anuales de gráficas preparados - LineData: ' . json_encode($lineData));
        \Log::info('Datos anuales de gráficas preparados - DonutData: ' . json_encode($donutData));
        
        $viewData = [
            'stats' => [
                'totalProduction' => $totalProduction,
                'totalApiaries' => $totalApiaries
            ],
            'lineData' => $lineData,
            'donutData' => $donutData,
            'year' => $year,
            'apiaryId' => $apiaryId,
            'apiaries' => $apiaries,
            'viewType' => 'annual'
        ];
        
        \Log::info('Datos anuales enviados a la vista: ' . json_encode($viewData));
        
        return view('senaapicola::panelpas', $viewData);
    }
}
