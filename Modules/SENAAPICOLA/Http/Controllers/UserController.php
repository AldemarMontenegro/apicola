<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\Person;
use Modules\SICA\Entities\Role;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        try {
            $users = User::with('roles')
                ->whereHas('roles', function ($query) {
                    $query->where('slug', 'like', 'senaapicola.%');
                })
                ->orderBy('nickname')
                ->paginate(10);

            return view('senaapicola::admin.users.index', compact('users'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Error al cargar usuarios: ' . $e->getMessage()]);
        }
    }

    public function create()
    {
        try {
            $roles = Role::where('slug', 'like', 'senaapicola.%')->get();
            return view('senaapicola::admin.users.create', compact('roles'));
        } catch (\Exception $e) {
            return redirect()->route('senaapicola.admin.users.index')
                ->with('error', 'Error al cargar roles: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $user = User::with('roles')->findOrFail($id);
            $roles = Role::where('slug', 'like', 'senaapicola.%')->get();
            return view('senaapicola::admin.users.edit', compact('user', 'roles'));
        } catch (\Exception $e) {
            return redirect()->route('senaapicola.admin.users.index')
                ->with('error', 'Error al cargar usuario: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nickname' => 'required|string|max:255|unique:users,nickname',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|integer|exists:roles,id',
        ], [
            'nickname.required' => 'El nombre completo es obligatorio.',
            'nickname.unique' => 'Este nombre ya está en uso.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'role_id.required' => 'Debe seleccionar un rol.',
            'role_id.exists' => 'El rol seleccionado no es válido.',
        ]);

        // Obtener una persona aleatoria
        $randomPerson = Person::inRandomOrder()->first();

        if (!$randomPerson) {
            return redirect()->back()->withErrors(['person_id' => 'No existen personas registradas para asignar.'])->withInput();
        }

        try {
            $user = new User();
            $user->nickname = $request->nickname;
            $user->email = $request->email;
            $user->person_id = $randomPerson->id; // asignamos aleatorio
            $user->password = Hash::make($request->password);
            $user->save();
            $user->roles()->sync([$request->input('role_id')]);

            return redirect()->route('senaapicola.admin.users.index')
                ->with('success', 'Usuario creado correctamente (persona asignada aleatoriamente)');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Error al crear el usuario: ' . $e->getMessage()])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nickname' => 'required|string|max:255|unique:users,nickname,' . $user->id,
            'email' => 'required|string|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role_id' => 'required|integer|exists:roles,id',
        ], [
            'nickname.required' => 'El nombre completo es obligatorio.',
            'nickname.unique' => 'Este nombre ya está en uso.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'role_id.required' => 'Debe seleccionar un rol.',
            'role_id.exists' => 'El rol seleccionado no es válido.',
        ]);

        // Guardar el nickname anterior para actualizar referencias
        $oldNickname = $user->nickname;
        $newNickname = $request->nickname;

        try {
            // Si el nickname cambió, actualizar todas las referencias primero
            if ($oldNickname !== $newNickname) {
                // Actualizar referencias en apiary_monitorings
                \DB::table('apiary_monitorings')
                    ->where('user_nickname', $oldNickname)
                    ->update(['user_nickname' => $newNickname]);

                // Actualizar referencias en production_monitorings (si existe)
                if (\Schema::hasTable('production_monitorings')) {
                    \DB::table('production_monitorings')
                        ->where('user_nickname', $oldNickname)
                        ->update(['user_nickname' => $newNickname]);
                }

                // Actualizar referencias en production_exits (si existe)
                if (\Schema::hasTable('production_exits')) {
                    \DB::table('production_exits')
                        ->where('user_nickname', $oldNickname)
                        ->update(['user_nickname' => $newNickname]);
                }

                \Log::info("Referencias actualizadas de '{$oldNickname}' a '{$newNickname}'");
            }

            // Ahora actualizar el usuario
            $user->nickname = $newNickname;
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();
            $user->roles()->sync([$request->input('role_id')]);

            return redirect()->route('senaapicola.admin.users.index')
                ->with('success', 'Usuario actualizado correctamente');
        } catch (\Exception $e) {
            \Log::error("Error al actualizar usuario: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Error al actualizar el usuario: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Eliminar roles antes de eliminar el usuario
            $user->roles()->detach();
            $user->delete();

            return redirect()->route('senaapicola.admin.users.index')
                ->with('success', 'Usuario eliminado correctamente');
        } catch (\Exception $e) {
            return redirect()->route('senaapicola.admin.users.index')
                ->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }
    
    public function report()
    {
        try {
            $users = User::with('roles')
                ->whereHas('roles', function ($query) {
                    $query->where('slug', 'like', 'senaapicola.%');
                })
                ->orderBy('nickname')
                ->get();

            $auth = Auth::user();
            $generatedByName = $auth ? ($auth->person->full_name ?? $auth->nickname) : 'Sistema';
            $generatedByRole = $auth ? $auth->roles()->pluck('name')->join(', ') : 'N/A';

            $pdf = Pdf::loadView('senaapicola::reports.users', compact('users', 'generatedByName', 'generatedByRole'))->setPaper('A4', 'portrait');
            return $pdf->download('reporte_usuarios.pdf');
        } catch (\Exception $e) {
            return redirect()->route('senaapicola.admin.users.index')
                ->with('error', 'Error al generar reporte: ' . $e->getMessage());
        }
    }
    
}
