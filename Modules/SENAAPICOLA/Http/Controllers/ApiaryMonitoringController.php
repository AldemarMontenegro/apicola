<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;
use Modules\SENAAPICOLA\Entities\Apiary;
use Modules\SENAAPICOLA\Entities\ApiaryMonitoring;

class ApiaryMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $apiaries = Apiary::all();
        $selectedApiary = $request->apiary_id;

        // Calcular estadísticas globales (de TODOS los seguimientos, sin filtros)
        $totalMonitorings = ApiaryMonitoring::count();
        $firstMonitoring = ApiaryMonitoring::orderBy('date')->first();
        $lastMonitoring = ApiaryMonitoring::orderByDesc('date')->first();

        // Consulta para la tabla (con filtros y paginación)
        $query = ApiaryMonitoring::with('apiary')
            ->when($selectedApiary, fn($q) => $q->where('apiary_id', $selectedApiary));

        // Aplicar paginación
        $monitorings = $query->latest()->paginate(10);

        return view('senaapicola::admin.monitorings.index', compact('monitorings', 'apiaries', 'selectedApiary', 'totalMonitorings', 'firstMonitoring', 'lastMonitoring'));
    }

    public function create()
    {
        $apiaries = Apiary::all();
        $users = User::with('roles')->get(); // Carga los roles junto con los usuarios

        return view('senaapicola::admin.monitorings.create', compact('apiaries', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'user_nickname' => 'nullable|exists:users,nickname',
            'role' => 'required|string|max:20',
            'description' => 'nullable|string|max:255',
        ]);

        ApiaryMonitoring::create($request->all());

        return redirect()->route('senaapicola.admin.monitorings.index')->with('success', 'Seguimiento registrado correctamente.');
    }

    public function edit($id)
    {
        $monitoring = ApiaryMonitoring::findOrFail($id);
        $apiaries = Apiary::all();
        $users = User::all();

        return view('senaapicola::admin.monitorings.edit', compact('monitoring', 'apiaries', 'users'));
    }

    public function update(Request $request, $id)
    {
        $monitoring = ApiaryMonitoring::findOrFail($id);

        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'user_nickname' => 'nullable|exists:users,nickname',
            'role' => 'required|string|max:20',
            'description' => 'nullable|string|max:255',
        ]);

        $monitoring->update($request->all());

        return redirect()->route('senaapicola.admin.monitorings.index')->with('success', 'Seguimiento actualizado correctamente.');
    }

    public function destroy($id)
    {
        $monitoring = ApiaryMonitoring::findOrFail($id);
        $monitoring->delete();

        return redirect()->route('senaapicola.admin.monitorings.index')->with('success', 'Seguimiento eliminado correctamente.');
    }

    public function reporte()
    {
        $monitorings = \Modules\SENAAPICOLA\Entities\ApiaryMonitoring::with('apiary')
            ->orderByDesc('date')
            ->get();

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Sistema';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'N/A';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('senaapicola::reports.monitorings', compact('monitorings', 'generatedByName', 'generatedByRole'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('reporte_seguimientos.pdf');
    }
    
    /**
     * Vista de seguimientos para pasantes (solo lectura)
     */
    public function internIndex(Request $request)
    {
        $apiaries = Apiary::all();
        $selectedApiary = $request->apiary_id;

        // Calcular estadísticas globales
        $totalMonitorings = ApiaryMonitoring::count();
        $firstMonitoring = ApiaryMonitoring::orderBy('date')->first();
        $lastMonitoring = ApiaryMonitoring::orderByDesc('date')->first();

        // Consulta para la tabla (solo lectura)
        $query = ApiaryMonitoring::with('apiary')
            ->when($selectedApiary, fn($q) => $q->where('apiary_id', $selectedApiary));

        // Aplicar paginación
        $monitorings = $query->latest()->paginate(10);

        return view('senaapicola::intern.monitorings.index', compact('monitorings', 'apiaries', 'selectedApiary', 'totalMonitorings', 'firstMonitoring', 'lastMonitoring'));
    }
    
    /**
     * Vista detallada de seguimiento para pasantes
     */
    public function internShow($id)
    {
        $monitoring = ApiaryMonitoring::with('apiary')->findOrFail($id);
        return view('senaapicola::intern.monitorings.show', compact('monitoring'));
    }
    
    /**
     * Reporte de seguimientos para pasantes
     */
    public function internReport()
    {
        $monitorings = \Modules\SENAAPICOLA\Entities\ApiaryMonitoring::with('apiary')
            ->orderByDesc('date')
            ->get();

        $auth = auth()->user();
        $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Pasante';
        $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'Pasante';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('senaapicola::reports.monitorings', compact('monitorings', 'generatedByName', 'generatedByRole'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('reporte_seguimientos_pasante.pdf');
    }
    
    /**
     * Crear seguimiento para pasantes
     */
    public function internCreate()
    {
        $apiaries = Apiary::all();
        $users = User::with('roles')->get(); // Carga los roles junto con los usuarios

        return view('senaapicola::intern.monitorings.create', compact('apiaries', 'users'));
    }
    
    /**
     * Guardar seguimiento para pasantes
     */
    public function internStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'user_nickname' => 'nullable|exists:users,nickname',
            'role' => 'required|string|max:20',
            'description' => 'nullable|string|max:255',
        ]);

        ApiaryMonitoring::create($request->all());

        return redirect()->route('senaapicola.intern.monitorings.index')->with('success', 'Seguimiento registrado correctamente.');
    }
    
    /**
     * Editar seguimiento para pasantes
     */
    public function internEdit($id)
    {
        $monitoring = ApiaryMonitoring::findOrFail($id);
        $apiaries = Apiary::all();
        $users = User::all();

        return view('senaapicola::intern.monitorings.edit', compact('monitoring', 'apiaries', 'users'));
    }
    
    /**
     * Actualizar seguimiento para pasantes
     */
    public function internUpdate(Request $request, $id)
    {
        $monitoring = ApiaryMonitoring::findOrFail($id);

        $request->validate([
            'date' => 'required|date',
            'apiary_id' => 'required|exists:apiaries,id',
            'user_nickname' => 'nullable|exists:users,nickname',
            'role' => 'required|string|max:20',
            'description' => 'nullable|string|max:255',
        ]);

        $monitoring->update($request->all());

        return redirect()->route('senaapicola.intern.monitorings.index')->with('success', 'Seguimiento actualizado correctamente.');
    }
    
    /**
     * Eliminar seguimiento para pasantes
     */
    public function internDestroy($id)
    {
        $monitoring = ApiaryMonitoring::findOrFail($id);
        $monitoring->delete();

        return redirect()->route('senaapicola.intern.monitorings.index')->with('success', 'Seguimiento eliminado correctamente.');
    }
}
