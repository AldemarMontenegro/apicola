<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SENAAPICOLA\Entities\Apiary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class ApiaryController extends Controller
{
    public function index(Request $request)
    {
        // Calcular estadísticas globales (de TODOS los apiarios, sin filtros)
        $totalApiaries = Apiary::count();
        $lastRegistered = Apiary::orderByDesc('created_at')->first();
        $firstRegistered = Apiary::orderBy('created_at')->first();

        // Consulta para la tabla (con filtros y paginación)
        $query = Apiary::query();

        // Aplicar filtro de búsqueda si existe
        if ($request->has('q') && !empty($request->q)) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('location', 'like', '%' . $request->q . '%');
            });
        }

        // Aplicar paginación
        $apiaries = $query->paginate(10);

        return view('senaapicola::admin.apiaries.index', compact('apiaries', 'totalApiaries', 'lastRegistered', 'firstRegistered'));
    }


    public function create()
    {
        return view('senaapicola::admin.apiaries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'location' => 'required|max:100',
        ]);

        // Log de los datos recibidos
        \Log::info('Datos recibidos para crear apiario (admin)', [
            'name' => $request->name,
            'location' => $request->location,
            'all_data' => $request->all()
        ]);

        // Verificar si ya existe un apiario con el mismo nombre o ubicación
        $existingApiary = Apiary::where('name', $request->name)
            ->orWhere('location', $request->location)
            ->first();

        // Log para debugging
        \Log::info('Validando duplicado de apiario (admin)', [
            'requested_name' => $request->name,
            'requested_location' => $request->location,
            'existing_apiary_found' => $existingApiary ? true : false,
            'existing_apiary_id' => $existingApiary ? $existingApiary->id : null,
            'existing_apiary_data' => $existingApiary ? $existingApiary->toArray() : null
        ]);

        if ($existingApiary) {
            $duplicateField = $existingApiary->name === $request->name ? 'nombre' : 'ubicación';
            
            \Log::warning('Intento de crear apiario duplicado (admin)', [
                'name' => $request->name,
                'location' => $request->location,
                'duplicate_field' => $duplicateField,
                'existing_apiary_id' => $existingApiary->id
            ]);
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => "Ya existe un apiario con el mismo {$duplicateField}."]);
        }

        // Crear el apiario
        $apiary = Apiary::create($request->all());
        
        \Log::info('Apiario creado exitosamente (admin)', [
            'apiary_id' => $apiary->id,
            'name' => $apiary->name,
            'location' => $apiary->location
        ]);

        return redirect()->route('senaapicola.admin.apiaries.index')->with('success', 'Apiario creado con éxito.');
    }

    public function edit($id)
    {
        $apiary = Apiary::findOrFail($id);
        return view('senaapicola::admin.apiaries.edit', compact('apiary'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:50',
            'location' => 'required|max:100',
        ]);

        $apiary = Apiary::findOrFail($id);

        // Verificar si ya existe otro apiario con el mismo nombre o ubicación (excluyendo el actual)
        $existingApiary = Apiary::where('id', '!=', $id)
            ->where(function($query) use ($request) {
                $query->where('name', $request->name)
                      ->orWhere('location', $request->location);
            })
            ->first();

        if ($existingApiary) {
            $duplicateField = $existingApiary->name === $request->name ? 'nombre' : 'ubicación';
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => "Ya existe otro apiario con el mismo {$duplicateField}."]);
        }

        $apiary->update($request->all());

        return redirect()->route('senaapicola.admin.apiaries.index')->with('success', 'Apiario actualizado.');
    }


    public function destroy($id)
    {
        Apiary::destroy($id);
        return redirect()->route('senaapicola.admin.apiaries.index')->with('success', 'Apiario eliminado.');
    }

    public function search(Request $request)
    {
        \Log::info('Búsqueda de apiarios solicitada', [
            'query' => $request->input('q'),
            'user' => auth()->user() ? auth()->user()->nickname : 'guest',
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'headers' => $request->headers->all(),
            'auth_check' => auth()->check(),
            'user_roles' => auth()->user() ? auth()->user()->roles()->pluck('name')->toArray() : []
        ]);
        
        // Verificar que el usuario esté autenticado
        if (!auth()->check()) {
            \Log::warning('Usuario no autenticado intentando buscar apiarios');
            return response()->json(['error' => 'No autorizado'], 401);
        }
        
        $query = $request->input('q');

        if ($query) {
            $apiaries = Apiary::where('name', 'like', '%' . $query . '%')
                              ->orWhere('location', 'like', '%' . $query . '%')
                              ->orderBy('name')
                              ->get();
        } else {
            $apiaries = Apiary::orderBy('name')->get();
        }

        \Log::info('Resultados de búsqueda', [
            'count' => $apiaries->count(),
            'query' => $query,
            'first_few' => $apiaries->take(3)->pluck('name')->toArray(),
            'response_data' => $apiaries->toArray()
        ]);
        
        return response()->json($apiaries);
    }

    



public function reporte()
{
    $apiaries = Apiary::all();
    
    $auth = auth()->user();
    $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Sistema';
    $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'N/A';
    
    $pdf = Pdf::loadView('senaapicola::reports.apiaries', compact('apiaries', 'generatedByName', 'generatedByRole'))->setPaper('A4', 'portrait');
    return $pdf->download('reporte_apiarios.pdf');
}

    /**
     * Vista de apiarios para pasantes (solo lectura)
     */
    public function internIndex(Request $request)
    {
        // Calcular estadísticas globales
        $totalApiaries = Apiary::count();
        $lastRegistered = Apiary::orderByDesc('created_at')->first();
        $firstRegistered = Apiary::orderBy('created_at')->first();

        // Consulta para la tabla (solo lectura)
        $query = Apiary::query();

        // Aplicar filtro de búsqueda si existe
        if ($request->has('q') && !empty($request->q)) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('location', 'like', '%' . $request->q . '%');
            });
        }

        // Aplicar paginación
        $apiaries = $query->paginate(10);

        return view('senaapicola::intern.apiaries.index', compact('apiaries', 'totalApiaries', 'lastRegistered', 'firstRegistered'));
    }
    
    /**
     * Vista detallada de apiario para pasantes
     */
    public function internShow($id)
    {
        // Cargar el apiario con todas las relaciones necesarias
        $apiary = Apiary::with(['hives', 'productions', 'monitorings'])
            ->withCount('hives')
            ->withSum('productions', 'quantity')
            ->findOrFail($id);
            
        // Calcular estadísticas adicionales
        $apiary->total_hives = $apiary->hives_count ?? 0;
        $apiary->total_production = $apiary->productions_sum ?? 0;
        $apiary->productions_count = $apiary->productions ? $apiary->productions->count() : 0;
        
        // Obtener solo las producciones de entrada (no salidas)
        $apiary->entry_productions = $apiary->productions ? $apiary->productions->where('action', 'entry') : collect();
        $apiary->entry_productions_sum = $apiary->entry_productions->sum('quantity');
        
        // Obtener seguimientos del apiario
        $apiary->monitorings = $apiary->monitorings ?? collect();
        $apiary->monitorings_count = $apiary->monitorings->count();
        
        return view('senaapicola::intern.apiaries.show', compact('apiary'));
    }
    
    /**
     * Reporte de apiarios para pasantes
     */
    public function internReport(Request $request)
    {
        $apiaries = Apiary::query()
            ->when($request->apiary_id, function ($query) use ($request) {
                $query->where('id', $request->apiary_id);
            })
            ->get();

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->full_name ?? $auth->nickname) : 'Pasante';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'Pasante';

        $pdf = Pdf::loadView('senaapicola::reports.apiaries', compact('apiaries', 'generatedByName', 'generatedByRole'))->setPaper('A4', 'portrait');
        return $pdf->download('reporte_apiarios_pasante.pdf');
    }

    /**
     * Crear apiario para pasantes
     */
    public function internCreate()
    {
        return view('senaapicola::intern.apiaries.create');
    }
    
    /**
     * Guardar apiario para pasantes
     */
    public function internStore(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'location' => 'required|max:100',
        ]);

        // Verificar si ya existe un apiario con el mismo nombre o ubicación
        $existingApiary = Apiary::where('name', $request->name)
            ->orWhere('location', $request->location)
            ->first();

        // Log para debugging
        \Log::info('Validando duplicado de apiario (intern)', [
            'requested_name' => $request->name,
            'requested_location' => $request->location,
            'existing_apiary_found' => $existingApiary ? true : false,
            'existing_apiary_id' => $existingApiary ? $existingApiary->id : null,
            'existing_apiary_data' => $existingApiary ? $existingApiary->toArray() : null
        ]);

        if ($existingApiary) {
            $duplicateField = $existingApiary->name === $request->name ? 'nombre' : 'ubicación';
            
            \Log::warning('Intento de crear apiario duplicado (intern)', [
                'name' => $request->name,
                'location' => $request->location,
                'duplicate_field' => $duplicateField,
                'existing_apiary_id' => $existingApiary->id
            ]);
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => "Ya existe un apiario con el mismo {$duplicateField}."]);
        }

        // Crear el apiario
        $apiary = Apiary::create($request->all());
        
        \Log::info('Apiario creado exitosamente (intern)', [
            'apiary_id' => $apiary->id,
            'name' => $apiary->name,
            'location' => $apiary->location
        ]);

        return redirect()->route('senaapicola.intern.apiaries.index')->with('success', 'Apiario creado con éxito.');
    }
    
    /**
     * Editar apiario para pasantes
     */
    public function internEdit($id)
    {
        $apiary = Apiary::findOrFail($id);
        return view('senaapicola::intern.apiaries.edit', compact('apiary'));
    }
    
    /**
     * Actualizar apiario para pasantes
     */
    public function internUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:50',
            'location' => 'required|max:100',
        ]);

        $apiary = Apiary::findOrFail($id);

        // Verificar si ya existe otro apiario con el mismo nombre o ubicación (excluyendo el actual)
        $existingApiary = Apiary::where('id', '!=', $id)
            ->where(function($query) use ($request) {
                $query->where('name', $request->name)
                      ->orWhere('location', $request->location);
            })
            ->first();

        if ($existingApiary) {
            $duplicateField = $existingApiary->name === $request->name ? 'nombre' : 'ubicación';
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => "Ya existe otro apiario con el mismo {$duplicateField}."]);
        }

        $apiary->update($request->all());

        return redirect()->route('senaapicola.intern.apiaries.index')->with('success', 'Apiario actualizado con éxito.');
    }
}
