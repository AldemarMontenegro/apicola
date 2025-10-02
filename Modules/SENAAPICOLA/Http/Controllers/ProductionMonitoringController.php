<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SENAAPICOLA\Entities\ProductionMonitoring;
use Modules\SENAAPICOLA\Entities\ProductionExit;
use Modules\SENAAPICOLA\Entities\Apiary;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductionMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $apiaryId = $request->get('apiary_id');

        // Calcular estadísticas globales (de TODAS las entradas, sin filtros)
        $total = ProductionMonitoring::where('action', 'entry')->sum('quantity');
        $firstProduction = ProductionMonitoring::where('action', 'entry')->orderBy('date')->first();
        $lastProduction = ProductionMonitoring::where('action', 'entry')->orderByDesc('date')->first();

        // Consulta para la tabla (con filtros y paginación)
        $query = ProductionMonitoring::with('apiary')->where('action', 'entry');

        if ($apiaryId) {
            $query->where('apiary_id', $apiaryId);
        }

        $apiaries = \Modules\SENAAPICOLA\Entities\Apiary::all();

        // Aplicar paginación
        $productions = $query->paginate(10);

        // Obtener también las salidas para mostrar en el índice
        $exits = ProductionExit::orderBy('date', 'desc')->get();

        return view('senaapicola::admin.productions.index', compact('productions', 'apiaries', 'total', 'firstProduction', 'lastProduction', 'exits'));
    }




    public function create()
    {
        $apiaries = Apiary::all();
        return view('senaapicola::admin.productions.create', compact('apiaries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'quantity' => 'required|integer|min:1',
            'product' => 'required|string|max:100',
            'action' => 'required|in:entry,exit',
            'destination_or_origin' => 'nullable|string|max:255',
        ]);

        ProductionMonitoring::create($request->all());

        return redirect()->route('senaapicola.admin.productions.index')->with('success', 'Registro de producción creado con éxito.');
    }

    public function storeExit(Request $request)
    {
        try {
            $request->validate([
                'date' => 'required|date',
                'quantity' => 'required|integer|min:1',
                'product' => 'required|string|max:100',
                'destination_or_origin' => 'nullable|string|max:255',
            ]);

            // Establecer automáticamente la acción como 'exit' para salidas
            $data = $request->all();
            $data['action'] = 'exit';

            \Log::info('Datos de salida a guardar:', $data);

            $exit = ProductionExit::create($data);

            \Log::info('Salida creada exitosamente:', ['id' => $exit->id]);

            return redirect()->route('senaapicola.admin.productions.index')->with('success', 'Salida de producción registrada con éxito.');
        } catch (\Exception $e) {
            \Log::error('Error al crear salida:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->withErrors(['error' => 'Error al registrar la salida: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit($id)
    {
        $production = ProductionMonitoring::findOrFail($id);
        $apiaries = Apiary::all();
        return view('senaapicola::admin.productions.edit', compact('production', 'apiaries'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'quantity' => 'required|integer|min:1',
            'product' => 'required|string|max:100',
            'action' => 'required|in:entry,exit',
            'destination_or_origin' => 'nullable|string|max:255',
        ]);

        $production = ProductionMonitoring::findOrFail($id);
        $production->update($request->all());

        return redirect()->route('senaapicola.admin.productions.index')->with('success', 'Registro actualizado.');
    }


    public function destroy($id)
    {
        ProductionMonitoring::destroy($id);
        return redirect()->route('senaapicola.admin.productions.index')->with('success', 'Registro eliminado.');
    }

    public function destroyExit($id)
    {
        ProductionExit::destroy($id);
        return redirect()->route('senaapicola.admin.productions.index')->with('success', 'Salida eliminada.');
    }

    

public function reporte(Request $request)
{
    $productions = ProductionMonitoring::with('apiary')
        ->when($request->apiary_id, function ($query) use ($request) {
            $query->where('apiary_id', $request->apiary_id);
        })
        ->get();

    $auth = auth()->user();
    $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Sistema';
    $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'N/A';

    $pdf = Pdf::loadView('senaapicola::reports.productions', compact('productions', 'generatedByName', 'generatedByRole'))->setPaper('A4', 'portrait');
    return $pdf->download('reporte_produccion.pdf');
}

    public function search(Request $request)
    {
        $query = $request->input('q');

        if ($query) {
            $productions = ProductionMonitoring::with('apiary')
                ->where('action', 'entry')
                ->where(function($q) use ($query) {
                    $q->where('product', 'like', '%' . $query . '%')
                      ->orWhereHas('apiary', function($apiaryQuery) use ($query) {
                          $apiaryQuery->where('name', 'like', '%' . $query . '%');
                      });
                })
                ->orderBy('date', 'desc')
                ->get();
        } else {
            $productions = ProductionMonitoring::with('apiary')
                ->where('action', 'entry')
                ->orderBy('date', 'desc')
                ->get();
        }

        return response()->json($productions);
    }

    public function createExit()
    {
        return view('senaapicola::admin.productions.create_exit');
    }
    
    /**
     * Vista de creación de entrada para pasantes
     */
    public function internCreate()
    {
        $apiaries = Apiary::all();
        return view('senaapicola::intern.productions.create', compact('apiaries'));
    }
    
    /**
     * Vista de creación de salida para pasantes
     */
    public function internCreateExit()
    {
        return view('senaapicola::intern.productions.create_exit');
    }
    
    /**
     * Guardar entrada de producción para pasantes
     */
    public function internStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'product' => 'required|string|max:100',
            'quantity' => 'required|numeric|min:0.01',
            'action' => 'required|in:entry',
            'destination_or_origin' => 'required|string|max:255',
        ]);

        try {
            $production = new ProductionMonitoring();
            $production->date = $request->date;
            $production->apiary_id = $request->apiary_id;
            $production->product = $request->product;
            $production->quantity = $request->quantity;
            $production->action = $request->action;
            $production->destination_or_origin = $request->destination_or_origin;
            $production->save();

            return redirect()->route('senaapicola.intern.productions.index')
                ->with('success', 'Entrada de producción registrada exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error al guardar entrada de producción: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Error al guardar la entrada de producción.']);
        }
    }
    
    /**
     * Guardar salida de producción para pasantes
     */
    public function internStoreExit(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'product' => 'required|string|max:100',
            'quantity' => 'required|numeric|min:0.01',
            'destination_or_origin' => 'required|string|max:255',
        ]);

        try {
            $exit = new ProductionExit();
            $exit->date = $request->date;
            $exit->product = $request->product;
            $exit->quantity = $request->quantity;
            $exit->action = 'exit';
            $exit->destination_or_origin = $request->destination_or_origin;
            $exit->save();

            return redirect()->route('senaapicola.intern.productions.index')
                ->with('success', 'Salida de producción registrada exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error al guardar salida de producción: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Error al guardar la salida de producción.']);
        }
    }
    
    /**
     * Vista de producción para pasantes (solo lectura)
     */
    public function internIndex(Request $request)
    {
        $apiaryId = $request->get('apiary_id');

        // Calcular estadísticas globales
        $total = ProductionMonitoring::where('action', 'entry')->sum('quantity');
        $firstProduction = ProductionMonitoring::where('action', 'entry')->orderBy('date')->first();
        $lastProduction = ProductionMonitoring::where('action', 'entry')->orderByDesc('date')->first();

        // Consulta para la tabla (solo lectura)
        $query = ProductionMonitoring::with('apiary')->where('action', 'entry');

        if ($apiaryId) {
            $query->where('apiary_id', $apiaryId);
        }

        $apiaries = \Modules\SENAAPICOLA\Entities\Apiary::all();

        // Aplicar paginación
        $productions = $query->paginate(10);

        return view('senaapicola::intern.productions.index', compact('productions', 'apiaries', 'total', 'firstProduction', 'lastProduction'));
    }
    

    
    /**
     * Reporte de producción para pasantes
     */
    public function internReport(Request $request)
    {
        $productions = ProductionMonitoring::with('apiary')
            ->where('action', 'entry')
            ->when($request->apiary_id, function ($query) use ($request) {
                $query->where('apiary_id', $request->apiary_id);
            })
            ->get();

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Pasante';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'Pasante';

        $pdf = Pdf::loadView('senaapicola::reports.productions', compact('productions', 'generatedByName', 'generatedByRole'))->setPaper('A4', 'portrait');
        return $pdf->download('reporte_produccion_pasante.pdf');
    }
    
    /**
     * Mostrar formulario de edición para pasantes
     */
    public function internEdit($id)
    {
        $production = ProductionMonitoring::with('apiary')->findOrFail($id);
        $apiaries = \Modules\SENAAPICOLA\Entities\Apiary::all();
        
        return view('senaapicola::intern.productions.edit', compact('production', 'apiaries'));
    }
    
    /**
     * Actualizar producción para pasantes
     */
    public function internUpdate(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'product' => 'required|string|max:100',
            'quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $production = ProductionMonitoring::findOrFail($id);
            $production->date = $request->date;
            $production->apiary_id = $request->apiary_id;
            $production->product = $request->product;
            $production->quantity = $request->quantity;
            $production->notes = $request->notes;
            $production->save();

            return redirect()->route('senaapicola.intern.productions.index')
                ->with('success', 'Producción actualizada exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error al actualizar producción: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Error al actualizar la producción.']);
        }
    }
    
    /**
     * Eliminar producción para pasantes
     */
    public function internDestroy($id)
    {
        try {
            $production = ProductionMonitoring::findOrFail($id);
            $production->delete();

            return redirect()->route('senaapicola.intern.productions.index')
                ->with('success', 'Producción eliminada exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error al eliminar producción: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => 'Error al eliminar la producción.']);
        }
    }
}
