<?php

use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\PasswordChangeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'force.password.change',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Roles routes with specific permissions
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:roles.index');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('permission:roles.create');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')->middleware('permission:roles.store');
    Route::get('roles/{role}', [RoleController::class, 'show'])->name('roles.show')->middleware('permission:roles.show');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('permission:roles.edit');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:roles.update');
    Route::delete('roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:roles.destroy');

    // Usuarios routes with specific permissions
    Route::get('usuarios', [UserController::class, 'index'])->name('usuarios.index')->middleware('permission:usuarios.index');
    Route::get('usuarios/{user}/edit', [UserController::class, 'edit'])->name('usuarios.edit')->middleware('permission:usuarios.edit');
    Route::put('usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update')->middleware('permission:usuarios.update');

    // Properties routes with specific permissions
    Route::get('properties', [PropertyController::class, 'index'])->name('properties.index')->middleware('permission:properties.index');
    Route::get('properties/create', [PropertyController::class, 'create'])->name('properties.create')->middleware('permission:properties.create');
    Route::post('properties', [PropertyController::class, 'store'])->name('properties.store')->middleware('permission:properties.store');
    Route::get('properties/{property}', [PropertyController::class, 'show'])->name('properties.show')->middleware('permission:properties.show');
    Route::get('properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit')->middleware('permission:properties.edit');
    Route::put('properties/{property}', [PropertyController::class, 'update'])->name('properties.update')->middleware('permission:properties.update');
    Route::delete('properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy')->middleware('permission:properties.destroy');

    // Propietarios routes with specific permissions
    Route::get('propietarios', [PropietarioController::class, 'index'])->name('propietarios.index')->middleware('permission:propietarios.index');
    Route::get('propietarios/create', [PropietarioController::class, 'create'])->name('propietarios.create')->middleware('permission:propietarios.create');
    Route::post('propietarios', [PropietarioController::class, 'store'])->name('propietarios.store')->middleware('permission:propietarios.store');
    Route::get('propietarios/{propietario}', [PropietarioController::class, 'show'])->name('propietarios.show')->middleware('permission:propietarios.show');
    Route::get('propietarios/{propietario}/edit', [PropietarioController::class, 'edit'])->name('propietarios.edit')->middleware('permission:propietarios.edit');
    Route::put('propietarios/{propietario}', [PropietarioController::class, 'update'])->name('propietarios.update')->middleware('permission:propietarios.update');
    Route::delete('propietarios/{propietario}', [PropietarioController::class, 'destroy'])->name('propietarios.destroy')->middleware('permission:propietarios.destroy');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {
    Route::get('/password/change', [PasswordChangeController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [PasswordChangeController::class, 'changePassword'])->name('password.change.update');
});
