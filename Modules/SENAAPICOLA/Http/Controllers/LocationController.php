<?php

namespace Modules\SENAAPICOLA\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SENAAPICOLA\Entities\Apiary;

class LocationController extends Controller
{
    public function index()
    {
        $apiaries = Apiary::all(['id', 'name', 'location']);
        
        // Debug detallado: mostrar qué datos tenemos
        foreach ($apiaries as $apiary) {
            \Log::info("Apiario {$apiary->name}:", [
                'location_raw' => $apiary->location,
                'tipo_location' => gettype($apiary->location),
                'longitud_location' => strlen($apiary->location)
            ]);
        }
        
        // Determinar qué vista usar según el rol del usuario
        if (auth()->check()) {
            if (checkRol('senaapicola.admin')) {
                return view('senaapicola::admin.ubicacion', compact('apiaries'));
            } elseif (checkRol('senaapicola.intern')) {
                return view('senaapicola::intern.ubicacion', compact('apiaries'));
            }
        }
        
        // Por defecto, usar la vista de admin
        return view('senaapicola::admin.ubicacion', compact('apiaries'));
    }

    public function getApiariesData()
    {
        $apiaries = Apiary::all(['id', 'name', 'location']);
        
        return response()->json($apiaries);
    }
}
