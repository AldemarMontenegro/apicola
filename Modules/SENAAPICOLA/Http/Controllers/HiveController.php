<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SENAAPICOLA\Entities\Hive;
use Modules\SENAAPICOLA\Entities\Apiary;
    use Barryvdh\DomPDF\Facade\Pdf;

class HiveController extends Controller
{
    public function index(Request $request)
    {
        $apiaries = Apiary::all();
        
        // Calcular estadísticas globales (de TODAS las colmenas, sin filtros)
        $totalHives = Hive::count();
        $lastHive = Hive::orderByDesc('created_at')->first();
        $firstHive = Hive::orderBy('created_at')->first();

        // Consulta para la tabla (con filtros y paginación)
        $query = Hive::with('apiary');

        if ($request->filled('apiary_id')) {
            $query->where('apiary_id', $request->apiary_id);
        }

        // Aplicar paginación
        $hives = $query->paginate(10);

        return view('senaapicola::admin.hives.index', compact('hives', 'apiaries', 'totalHives', 'lastHive', 'firstHive'));
    }


    public function create()
    {
        $apiaries = Apiary::all();
        return view('senaapicola::admin.hives.create', compact('apiaries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'apiary_id' => 'required|exists:apiaries,id',
        ]);

        // Verificar si ya existe una colmena con el mismo nombre en el mismo apiario
        $existingHive = Hive::where('name', $request->name)
            ->where('apiary_id', $request->apiary_id)
            ->first();

        // Log para debugging
        \Log::info('Validando duplicado de colmena (admin)', [
            'requested_name' => $request->name,
            'requested_apiary_id' => $request->apiary_id,
            'existing_hive_found' => $existingHive ? true : false,
            'existing_hive_id' => $existingHive ? $existingHive->id : null,
            'existing_hive_data' => $existingHive ? $existingHive->toArray() : null
        ]);

        if ($existingHive) {
            \Log::warning('Intento de crear colmena duplicada (admin)', [
                'name' => $request->name,
                'apiary_id' => $request->apiary_id,
                'existing_hive_id' => $existingHive->id
            ]);
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => 'Ya existe una colmena con el mismo nombre en este apiario.']);
        }

        // Crear la colmena
        $hive = Hive::create($request->all());
        
        \Log::info('Colmena creada exitosamente (admin)', [
            'hive_id' => $hive->id,
            'name' => $hive->name,
            'apiary_id' => $hive->apiary_id
        ]);

        return redirect()->route('senaapicola.admin.hives.index')->with('success', 'Colmena creada con éxito.');
    }

    public function edit($id)
    {
        $hive = Hive::findOrFail($id);
        $apiaries = Apiary::all();
        return view('senaapicola::admin.hives.edit', compact('hive', 'apiaries'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:50',
            'apiary_id' => 'required|exists:apiaries,id',
        ]);

        $hive = Hive::findOrFail($id);

        // Verificar si ya existe otra colmena con el mismo nombre en el mismo apiario (excluyendo la actual)
        $existingHive = Hive::where('id', '!=', $id)
            ->where('name', $request->name)
            ->where('apiary_id', $request->apiary_id)
            ->first();

        if ($existingHive) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => 'Ya existe otra colmena con el mismo nombre en este apiario.']);
        }

        $hive->update($request->all());

        return redirect()->route('senaapicola.admin.hives.index')->with('success', 'Colmena actualizada.');
    }

    public function destroy($id)
    {
        Hive::destroy($id);
        return redirect()->route('senaapicola.admin.hives.index')->with('success', 'Colmena eliminada.');
    }



    public function search(Request $request)
    {
        $query = $request->input('q');

        if ($query) {
            $hives = Hive::with('apiary')
                ->where('name', 'like', '%' . $query . '%')
                ->orWhereHas('apiary', function($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%');
                })
                ->orderBy('name')
                ->get();
        } else {
            $hives = Hive::with('apiary')->orderBy('name')->get();
        }

        return response()->json($hives);
    }

    public function reporte(Request $request)
    {
        $hives = Hive::with('apiary')
            ->when($request->apiary_id, function ($query) use ($request) {
                $query->where('apiary_id', $request->apiary_id);
            })
            ->get();

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Sistema';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'N/A';

        $pdf = Pdf::loadView('senaapicola::reports.hives', compact('hives', 'generatedByName', 'generatedByRole'))->setPaper('A4', 'portrait');
        return $pdf->download('reporte_colmenas.pdf');
    }
    
    /**
     * Vista de colmenas para pasantes (solo lectura)
     */
    public function internIndex(Request $request)
    {
        $apiaries = Apiary::all();
        
        // Calcular estadísticas globales
        $totalHives = Hive::count();
        $lastHive = Hive::orderByDesc('created_at')->first();
        $firstHive = Hive::orderBy('created_at')->first();

        // Consulta para la tabla (solo lectura)
        $query = Hive::with('apiary');

        if ($request->filled('apiary_id')) {
            $query->where('apiary_id', $request->apiary_id);
        }

        // Aplicar paginación
        $hives = $query->paginate(10);

        return view('senaapicola::intern.hives.index', compact('hives', 'apiaries', 'totalHives', 'lastHive', 'firstHive'));
    }
    
    /**
     * Vista detallada de colmena para pasantes
     */
    public function internShow($id)
    {
        $hive = Hive::with('apiary')->findOrFail($id);
        return view('senaapicola::intern.hives.show', compact('hive'));
    }
    
    /**
     * Reporte de colmenas para pasantes
     */
    public function internReport(Request $request)
    {
        $hives = Hive::with('apiary')
            ->when($request->apiary_id, function ($query) use ($request) {
                $query->where('apiary_id', $request->apiary_id);
            })
            ->get();

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Pasante';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'Pasante';

        $pdf = Pdf::loadView('senaapicola::reports.hives', compact('hives', 'generatedByName', 'generatedByRole'))->setPaper('A4', 'portrait');
        return $pdf->download('reporte_colmenas_pasante.pdf');
    }
    
    /**
     * Crear colmena para pasantes
     */
    public function internCreate()
    {
        $apiaries = Apiary::all();
        return view('senaapicola::intern.hives.create', compact('apiaries'));
    }
    
    /**
     * Guardar colmena para pasantes
     */
    public function internStore(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'apiary_id' => 'required|exists:apiaries,id',
        ]);

        // Verificar si ya existe una colmena con el mismo nombre en el mismo apiario
        $existingHive = Hive::where('name', $request->name)
            ->where('apiary_id', $request->apiary_id)
            ->first();

        // Log para debugging
        \Log::info('Validando duplicado de colmena (intern)', [
            'requested_name' => $request->name,
            'requested_apiary_id' => $request->apiary_id,
            'existing_hive_found' => $existingHive ? true : false,
            'existing_hive_id' => $existingHive ? $existingHive->id : null
        ]);

        if ($existingHive) {
            \Log::warning('Intento de crear colmena duplicada (intern)', [
                'name' => $request->name,
                'apiary_id' => $request->apiary_id,
                'existing_hive_id' => $existingHive->id
            ]);
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => 'Ya existe una colmena con el mismo nombre en este apiario.']);
        }

        // Crear la colmena
        $hive = Hive::create($request->all());
        
        \Log::info('Colmena creada exitosamente (intern)', [
            'hive_id' => $hive->id,
            'name' => $hive->name,
            'apiary_id' => $hive->apiary_id
        ]);

        return redirect()->route('senaapicola.intern.hives.index')->with('success', 'Colmena creada con éxito.');
    }
    
    /**
     * Editar colmena para pasantes
     */
    public function internEdit($id)
    {
        $hive = Hive::findOrFail($id);
        $apiaries = Apiary::all();
        return view('senaapicola::intern.hives.edit', compact('hive', 'apiaries'));
    }
    
    /**
     * Actualizar colmena para pasantes
     */
    public function internUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:50',
            'apiary_id' => 'required|exists:apiaries,id',
        ]);

        $hive = Hive::findOrFail($id);

        // Verificar si ya existe otra colmena con el mismo nombre en el mismo apiario (excluyendo la actual)
        $existingHive = Hive::where('id', '!=', $id)
            ->where('name', $request->name)
            ->where('apiary_id', $request->apiary_id)
            ->first();

        if ($existingHive) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => 'Ya existe otra colmena con el mismo nombre en este apiario.']);
        }

        $hive->update($request->all());

        return redirect()->route('senaapicola.intern.hives.index')->with('success', 'Colmena actualizada con éxito.');
    }
    
    /**
     * Eliminar colmena para pasantes
     */
    public function internDestroy($id)
    {
        Hive::destroy($id);
        return redirect()->route('senaapicola.intern.hives.index')->with('success', 'Colmena eliminada con éxito.');
    }
}
