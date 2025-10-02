<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SENAAPICOLA\Entities\ProductionMonitoring;
use Modules\SENAAPICOLA\Entities\ProductionExit;

class MovementController extends Controller
{
    public function index()
    {
        // Entradas a Bodega (desde ProductionMonitoring)
        $entradas = ProductionMonitoring::where('action', 'entry')
            ->where('destination_or_origin', 'Bodega')
            ->sum('quantity');

        // Salidas desde ProductionMonitoring
        $salidasMonitoring = ProductionMonitoring::where('action', 'exit')
            ->sum('quantity');
            
        // Salidas desde ProductionExit
        $salidasExit = ProductionExit::sum('quantity');
        
        // Total de salidas
        $salidas = $salidasMonitoring + $salidasExit;

        // Stock disponible en Bodega (no permitir valores negativos)
        $disponibleBodega = max(0, $entradas - $salidas);

        return view('senaapicola::admin.movements.index', compact('entradas', 'salidas', 'disponibleBodega'));
    }


    public function bodega(Request $request)
    {
        // Solo entradas a bodega
        $query = ProductionMonitoring::with('apiary')
            ->where('action', 'entry')
            ->where('destination_or_origin', 'Bodega');

        // Filtro por apiario
        if ($request->filled('apiary_id')) {
            $query->where('apiary_id', $request->apiary_id);
        }

        $entries = $query->orderByDesc('date')->paginate(10);
        $apiaries = \Modules\SENAAPICOLA\Entities\Apiary::all();

        return view('senaapicola::admin.movements.bodega', compact('entries', 'apiaries'));
    }

    public function agroindustria()
    {
        // Salidas desde ProductionMonitoring
        $exitsMonitoring = ProductionMonitoring::with('apiary')
            ->where('action', 'exit')
            ->orderByDesc('date')
            ->get();
            
        // Salidas desde ProductionExit
        $exitsFromTable = ProductionExit::orderByDesc('date')->get();
        
        // Combinar ambas colecciones y paginar
        $exits = $exitsMonitoring->concat($exitsFromTable)
            ->sortByDesc('date')
            ->forPage(1, 10); // Paginación manual de 10 elementos

        return view('senaapicola::admin.movements.agroindustria', compact('exits'));
    }

    public function reporteMovimientos()
    {
        $entries = ProductionMonitoring::with('apiary')
            ->where('action', 'entry')
            ->orderByDesc('date')
            ->get();

        // Salidas desde ProductionMonitoring
        $exitsMonitoring = ProductionMonitoring::where('action', 'exit')
            ->orderByDesc('date')
            ->get();
            
        // Salidas desde ProductionExit
        $exitsFromTable = ProductionExit::orderByDesc('date')->get();
        
        // Combinar ambas colecciones de salidas
        $exits = $exitsMonitoring->concat($exitsFromTable)
            ->sortByDesc('date');

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Sistema';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'N/A';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('senaapicola::reports.movements', compact('entries', 'exits', 'generatedByName', 'generatedByRole'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('reporte_movimientos.pdf');
    }
    
    /**
     * Vista de movimientos para pasantes (solo lectura)
     */
    public function internIndex()
    {
        // Entradas a Bodega (desde ProductionMonitoring)
        $entradas = ProductionMonitoring::where('action', 'entry')
            ->where('destination_or_origin', 'Bodega')
            ->sum('quantity');

        // Salidas desde ProductionMonitoring
        $salidasMonitoring = ProductionMonitoring::where('action', 'exit')
            ->sum('quantity');
            
        // Salidas desde ProductionExit
        $salidasExit = ProductionExit::sum('quantity');
        
        // Total de salidas
        $salidas = $salidasMonitoring + $salidasExit;

        // Stock disponible en Bodega (no permitir valores negativos)
        $disponibleBodega = max(0, $entradas - $salidas);

        return view('senaapicola::intern.movements.index', compact('entradas', 'salidas', 'disponibleBodega'));
    }
    
    /**
     * Vista de entradas para pasantes
     */
    public function internBodega(Request $request)
    {
        // Solo entradas a bodega
        $query = ProductionMonitoring::with('apiary')
            ->where('action', 'entry')
            ->where('destination_or_origin', 'Bodega');

        // Filtro por apiario
        if ($request->filled('apiary_id')) {
            $query->where('apiary_id', $request->apiary_id);
        }

        $entries = $query->orderByDesc('date')->paginate(10);
        $apiaries = \Modules\SENAAPICOLA\Entities\Apiary::all();

        return view('senaapicola::intern.movements.bodega', compact('entries', 'apiaries'));
    }
    
    /**
     * Vista de salidas para pasantes
     */
    public function internAgroindustria()
    {
        // Salidas desde ProductionMonitoring
        $exitsMonitoring = ProductionMonitoring::with('apiary')
            ->where('action', 'exit')
            ->orderByDesc('date')
            ->get();
            
        // Salidas desde ProductionExit
        $exitsFromTable = ProductionExit::orderByDesc('date')->get();
        
        // Combinar ambas colecciones y paginar
        $exits = $exitsMonitoring->concat($exitsFromTable)
            ->sortByDesc('date')
            ->forPage(1, 10); // Paginación manual de 10 elementos

        return view('senaapicola::intern.movements.agroindustria', compact('exits'));
    }
    
    /**
     * Reporte de movimientos para pasantes
     */
    public function internReport()
    {
        $entries = ProductionMonitoring::with('apiary')
            ->where('action', 'entry')
            ->orderByDesc('date')
            ->get();

        // Salidas desde ProductionMonitoring
        $exitsMonitoring = ProductionMonitoring::where('action', 'exit')
            ->orderByDesc('date')
            ->get();
            
        // Salidas desde ProductionExit
        $exitsFromTable = ProductionExit::orderByDesc('date')->get();
        
        // Combinar ambas colecciones de salidas
        $exits = $exitsMonitoring->concat($exitsFromTable)
            ->sortByDesc('date');

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Pasante';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'Pasante';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('senaapicola::reports.movements', compact('entries', 'exits', 'generatedByName', 'generatedByRole'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('reporte_movimientos_pasante.pdf');
    }
}
