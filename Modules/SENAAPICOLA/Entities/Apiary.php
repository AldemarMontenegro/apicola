<?php
// Modules/SENAAPICOLA/Entities/Apiary.php

namespace Modules\SENAAPICOLA\Entities;

use Illuminate\Database\Eloquent\Model;

class Apiary extends Model
{
    protected $table = 'apiaries';
    protected $fillable = ['name', 'location'];
    
    public function hives()
    {
        return $this->hasMany(Hive::class);
    }

    public function productionMonitorings()
    {
        return $this->hasMany(ProductionMonitoring::class);
    }
    
    // Alias para compatibilidad
    public function productions()
    {
        return $this->productionMonitorings();
    }
    
    // Relación con seguimientos
    public function monitorings()
    {
        return $this->hasMany(ApiaryMonitoring::class);
    }
    
    // Accessor para extraer latitud y longitud del campo location
    public function getLatLongAttribute()
    {
        $location = $this->location;
        
        // Debug: mostrar qué estamos procesando
        \Log::info("Procesando location: '{$location}' para apiario ID: {$this->id}");
        
        // Patrón 1: coordenadas en formato "lat,long" o "lat, long"
        $pattern1 = '/^(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)$/';
        if (preg_match($pattern1, $location, $matches)) {
            $lat = (float) $matches[1];
            $lng = (float) $matches[2];
            
            \Log::info("Coordenadas encontradas (formato 1): lat={$lat}, lng={$lng}");
            
            // Validar que las coordenadas sean razonables (cualquier lugar del mundo)
            if ($lat >= -90.0 && $lat <= 90.0 && $lng >= -180.0 && $lng <= 180.0) {
                return [
                    'latitud' => $lat,
                    'longitud' => $lng,
                ];
            } else {
                \Log::warning("Coordenadas fuera de rango válido: lat={$lat}, lng={$lng}");
            }
        }
        
        // Patrón 2: coordenadas con texto adicional "Ubicación: lat,long"
        $pattern2 = '/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/';
        if (preg_match($pattern2, $location, $matches)) {
            $lat = (float) $matches[1];
            $lng = (float) $matches[2];
            
            \Log::info("Coordenadas encontradas (formato 2): lat={$lat}, lng={$lng}");
            
            // Validar que las coordenadas sean razonables (cualquier lugar del mundo)
            if ($lat >= -90.0 && $lat <= 90.0 && $lng >= -180.0 && $lng <= 180.0) {
                return [
                    'latitud' => $lat,
                    'longitud' => $lng,
                ];
            } else {
                \Log::warning("Coordenadas fuera de rango válido: lat={$lat}, lng={$lng}");
            }
        }
        
        // Patrón 3: coordenadas separadas por punto y coma "lat;long"
        $pattern3 = '/^(-?\d+\.\d+);(-?\d+\.\d+)$/';
        if (preg_match($pattern3, $location, $matches)) {
            $lat = (float) $matches[1];
            $lng = (float) $matches[2];
            
            \Log::info("Coordenadas encontradas (formato 3): lat={$lat}, lng={$lng}");
            
            // Validar que las coordenadas sean razonables (cualquier lugar del mundo)
            if ($lat >= -90.0 && $lat <= 90.0 && $lng >= -180.0 && $lng <= 180.0) {
                return [
                    'latitud' => $lat,
                    'longitud' => $lng,
                ];
            } else {
                \Log::warning("Coordenadas fuera de rango válido: lat={$lat}, lng={$lng}");
            }
        }
        
        \Log::warning("No se encontró patrón de coordenadas en: '{$location}'");
        
        return null;
    }
}
