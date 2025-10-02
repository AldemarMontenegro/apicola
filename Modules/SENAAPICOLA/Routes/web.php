<?php

use Illuminate\Support\Facades\Route;
use Modules\SENAAPICOLA\Http\Controllers\DashboardController;
use Modules\SENAAPICOLA\Http\Controllers\ApiaryController;
use Modules\SENAAPICOLA\Http\Controllers\HiveController;
use Modules\SENAAPICOLA\Http\Controllers\ProductionMonitoringController;
use Modules\SENAAPICOLA\Http\Controllers\ApiaryMonitoringController;
use Modules\SENAAPICOLA\Http\Controllers\MovementController;
use Modules\SENAAPICOLA\Http\Controllers\UserController;
use Modules\SENAAPICOLA\Http\Controllers\LogoutController;

// Ruta principal del módulo SENAAPICOLA
Route::get('/', function () {
    return view('senaapicola::layouts.masterusers');
})->name('senaapicola.index');

// Rutas para páginas públicas
Route::get('welcome', function () {
    return view('senaapicola::layouts.masterusers');
})->name('senaapicola.welcome');

Route::get('informate', function () {
    return view('senaapicola::informate');
})->name('senaapicola.informate');

Route::get('conocenos', function () {
    return view('senaapicola::conocenos');
})->name('senaapicola.conocenos');



// Ruta personalizada para logout
Route::get('logout', [LogoutController::class, 'logout'])->name('senaapicola.logout');

// Panel principal
Route::get('index', [DashboardController::class, 'index'])->name('cefa.senaapicola.index');

// Paneles según rol
Route::get('admin/welcome', [DashboardController::class, 'index'])->name('senaapicola.admin.welcome');
Route::get('intern/welcome', function () { return view('senaapicola::panelpas'); })->name('senaapicola.intern.panelpas');



// ==========================
// Rutas para pasantes (intern)
// ==========================
Route::prefix('intern')->name('senaapicola.intern.')->group(function () {
    
    // Dashboard para pasantes
    Route::get('dashboard', [DashboardController::class, 'internDashboard'])->name('dashboard');
    Route::get('bienvenido', [DashboardController::class, 'internDashboard'])->name('bienvenido');
    
    // Apiarios para pasantes (solo lectura)
    Route::get('apiaries', [ApiaryController::class, 'internIndex'])->name('apiaries.index');
    Route::get('apiaries/create', [ApiaryController::class, 'internCreate'])->name('apiaries.create');
    Route::post('apiaries', [ApiaryController::class, 'internStore'])->name('apiaries.store');
    Route::get('apiaries/{id}', [ApiaryController::class, 'internShow'])->name('apiaries.show');
    Route::get('apiaries/{id}/edit', [ApiaryController::class, 'internEdit'])->name('apiaries.edit');
    Route::put('apiaries/{id}', [ApiaryController::class, 'internUpdate'])->name('apiaries.update');
    Route::get('reporte-apiarios', [ApiaryController::class, 'internReport'])->name('apiaries.report');
    
    // Colmenas para pasantes (CRUD completo)
    Route::get('hives', [HiveController::class, 'internIndex'])->name('hives.index');
    Route::get('hives/create', [HiveController::class, 'internCreate'])->name('hives.create');
    Route::post('hives', [HiveController::class, 'internStore'])->name('hives.store');
    Route::get('hives/{id}', [HiveController::class, 'internShow'])->name('hives.show');
    Route::get('hives/{id}/edit', [HiveController::class, 'internEdit'])->name('hives.edit');
    Route::put('hives/{id}', [HiveController::class, 'internUpdate'])->name('hives.update');
    Route::delete('hives/{id}', [HiveController::class, 'internDestroy'])->name('hives.destroy');
    Route::get('reporte-colmenas', [HiveController::class, 'internReport'])->name('hives.report');
    
    // Producción para pasantes (CRUD completo)
    Route::get('productions', [ProductionMonitoringController::class, 'internIndex'])->name('productions.index');
    Route::get('productions/create', [ProductionMonitoringController::class, 'internCreate'])->name('productions.create');
    Route::get('productions/create-exit', [ProductionMonitoringController::class, 'internCreateExit'])->name('productions.create_exit');
    Route::post('productions', [ProductionMonitoringController::class, 'internStore'])->name('productions.store');
    Route::post('productions/store-exit', [ProductionMonitoringController::class, 'internStoreExit'])->name('productions.store_exit');
    Route::get('productions/{id}/edit', [ProductionMonitoringController::class, 'internEdit'])->name('productions.edit');
    Route::put('productions/{id}', [ProductionMonitoringController::class, 'internUpdate'])->name('productions.update');
    Route::delete('productions/{id}', [ProductionMonitoringController::class, 'internDestroy'])->name('productions.destroy');
    Route::get('reporte-produccion', [ProductionMonitoringController::class, 'internReport'])->name('productions.report');
    
    // Seguimientos para pasantes (CRUD completo)
    Route::get('monitorings', [ApiaryMonitoringController::class, 'internIndex'])->name('monitorings.index');
    Route::get('monitorings/create', [ApiaryMonitoringController::class, 'internCreate'])->name('monitorings.create');
    Route::post('monitorings', [ApiaryMonitoringController::class, 'internStore'])->name('monitorings.store');
    Route::get('monitorings/{id}', [ApiaryMonitoringController::class, 'internShow'])->name('monitorings.show');
    Route::get('monitorings/{id}/edit', [ApiaryMonitoringController::class, 'internEdit'])->name('monitorings.edit');
    Route::put('monitorings/{id}', [ApiaryMonitoringController::class, 'internUpdate'])->name('monitorings.update');
    Route::delete('monitorings/{id}', [ApiaryMonitoringController::class, 'internDestroy'])->name('monitorings.destroy');
    Route::get('reporte-seguimientos', [ApiaryMonitoringController::class, 'internReport'])->name('monitorings.report');
    
    // Movimientos para pasantes (solo lectura)
    Route::get('movements', [MovementController::class, 'internIndex'])->name('movements.index');
    Route::get('movements/bodega', [MovementController::class, 'internBodega'])->name('movements.bodega');
    Route::get('movements/agroindustria', [MovementController::class, 'internAgroindustria'])->name('movements.agroindustria');
    Route::get('reporte-movimientos', [MovementController::class, 'internReport'])->name('movements.report');
    
    // Ubicación de Apiarios para pasantes
    Route::get('ubicacion', [\Modules\SENAAPICOLA\Http\Controllers\LocationController::class, 'index'])->name('ubicacion');
    
    // Búsqueda de apiarios para pasantes
    Route::get('apiaries/search', [ApiaryController::class, 'search'])->name('apiaries.search');
    
    // Ruta de prueba para verificar que el controlador funcione
    Route::get('apiaries/test', function() {
        return response()->json(['message' => 'Ruta de prueba funcionando', 'timestamp' => now()]);
    })->name('apiaries.test');
});

// ==========================
// Todas las rutas bajo admin
// ==========================
Route::prefix('admin')->name('senaapicola.admin.')->group(function () {
    
    // ==========================
    // CRUD Apiarios
    // ==========================
    Route::prefix('apiaries')->name('apiaries.')->group(function () {
        Route::get('/', [ApiaryController::class, 'index'])->name('index');
        Route::get('/create', [ApiaryController::class, 'create'])->name('create');
        Route::post('/', [ApiaryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ApiaryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ApiaryController::class, 'update'])->name('update');
        Route::delete('/{id}', [ApiaryController::class, 'destroy'])->name('destroy');
    });

    Route::get('/apiaries/search', [ApiaryController::class, 'search'])->name('apiaries.search');
    Route::get('/reporte-apiarios', [ApiaryController::class, 'reporte'])->name('apiaries.report');

    // ==========================
    // CRUD Colmenas
    // ==========================
    Route::prefix('hives')->name('hives.')->group(function () {
        Route::get('/', [HiveController::class, 'index'])->name('index');
        Route::get('/create', [HiveController::class, 'create'])->name('create');
        Route::post('/', [HiveController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [HiveController::class, 'edit'])->name('edit');
        Route::put('/{id}', [HiveController::class, 'update'])->name('update');
        Route::delete('/{id}', [HiveController::class, 'destroy'])->name('destroy');
    });

    Route::get('/reporte-colmenas', [HiveController::class, 'reporte'])->name('hives.report');
    Route::get('/colmenas/search', [HiveController::class, 'search'])->name('hives.search');

    // ==========================
    // CRUD Producción
    // ==========================
    Route::prefix('productions')->name('productions.')->group(function () {
        Route::get('/', [ProductionMonitoringController::class, 'index'])->name('index');
        Route::get('/create', [ProductionMonitoringController::class, 'create'])->name('create');
        Route::get('/create-exit', [ProductionMonitoringController::class, 'createExit'])->name('create_exit');
        Route::get('/search', [ProductionMonitoringController::class, 'search'])->name('search');
        Route::post('/', [ProductionMonitoringController::class, 'store'])->name('store');
        Route::post('/store-exit', [ProductionMonitoringController::class, 'storeExit'])->name('store_exit');
        Route::get('/{id}/edit', [ProductionMonitoringController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductionMonitoringController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductionMonitoringController::class, 'destroy'])->name('destroy');
        Route::delete('/exit/{id}', [ProductionMonitoringController::class, 'destroyExit'])->name('destroy_exit');
        Route::get('/summary', [ProductionMonitoringController::class, 'summary'])->name('summary');
    });

    Route::get('/reporte-produccion', [ProductionMonitoringController::class, 'reporte'])->name('productions.report');

    // ==========================
    // Seguimientos
    // ==========================
    Route::prefix('seguimientos')->name('monitorings.')->group(function () {
        Route::get('/', [ApiaryMonitoringController::class, 'index'])->name('index');
        Route::get('/crear', [ApiaryMonitoringController::class, 'create'])->name('create');
        Route::post('/', [ApiaryMonitoringController::class, 'store'])->name('store');
        Route::get('/{id}/editar', [ApiaryMonitoringController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ApiaryMonitoringController::class, 'update'])->name('update');
        Route::delete('/{id}', [ApiaryMonitoringController::class, 'destroy'])->name('destroy');
    });

    Route::get('/reporte-seguimientos', [ApiaryMonitoringController::class, 'reporte'])->name('monitorings.report');

    // ==========================
    // Movimientos
    // ==========================
    Route::prefix('movimientos')->name('movements.')->group(function () {
        Route::get('/', [MovementController::class, 'index'])->name('index');
        Route::get('/bodega', [MovementController::class, 'bodega'])->name('bodega');
        Route::get('/agroindustria', [MovementController::class, 'agroindustria'])->name('agroindustria');
    });

    Route::get('/reporte-movimientos', [MovementController::class, 'reporteMovimientos'])->name('movements.report.all');

    // ==========================
    // Ubicación de Apiarios
    // ==========================
    Route::get('/ubicacion', [\Modules\SENAAPICOLA\Http\Controllers\LocationController::class, 'index'])->name('ubicacion');

    // ==========================
    // CRUD Usuarios (solo admin)
    // ==========================
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
        Route::get('/report', [UserController::class, 'report'])->name('report');
    });
});

// Ruta de prueba para verificar que el módulo funcione
Route::get('test', function() {
    return 'Módulo SENAAPICOLA funcionando correctamente';
})->name('senaapicola.test');

