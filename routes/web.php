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
    Route::get('/redirect-by-permissions', function () {
        return redirect()->route('dashboard');
    })->middleware('redirect.permissions')->name('redirect.by.permissions');

    Route::get('/no-permissions', function () {
        return view('errors.no-permissions');
    })->name('no-permissions');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard')->middleware('permission:dashboard');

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
    Route::get('usuarios/create', [UserController::class, 'create'])->name('usuarios.create')->middleware('permission:usuarios.create');
    Route::post('usuarios', [UserController::class, 'store'])->name('usuarios.store')->middleware('permission:usuarios.store');
    Route::get('usuarios/{user}', [UserController::class, 'show'])->name('usuarios.show')->middleware('permission:usuarios.show');
    Route::get('usuarios/{user}/edit', [UserController::class, 'edit'])->name('usuarios.edit')->middleware('permission:usuarios.edit');
    Route::put('usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update')->middleware('permission:usuarios.update');
    Route::delete('usuarios/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy')->middleware('permission:usuarios.destroy');
    Route::get('usuarios/{user}/assign-property', [UserController::class, 'assignPropertyForm'])->name('usuarios.assign-property')->middleware('permission:usuarios.update');
    Route::post('usuarios/{user}/assign-property', [UserController::class, 'assignProperty'])->name('usuarios.assign-property.store')->middleware('permission:usuarios.update');

    // Payments/Cartera routes with specific permissions
    Route::get('payments', [\App\Http\Controllers\PaymentController::class, 'index'])->name('payments.index')->middleware('permission:payments.index');
    Route::get('payments/create', [\App\Http\Controllers\PaymentController::class, 'create'])->name('payments.create')->middleware('permission:payments.create');
    Route::post('payments', [\App\Http\Controllers\PaymentController::class, 'store'])->name('payments.store')->middleware('permission:payments.store');
    Route::get('payments/{payment}', [\App\Http\Controllers\PaymentController::class, 'show'])->name('payments.show')->middleware('permission:payments.show');
    Route::get('payments/{payment}/edit', [\App\Http\Controllers\PaymentController::class, 'edit'])->name('payments.edit')->middleware('permission:payments.edit');
    Route::put('payments/{payment}', [\App\Http\Controllers\PaymentController::class, 'update'])->name('payments.update')->middleware('permission:payments.update');
    Route::delete('payments/{id}', [\App\Http\Controllers\PaymentController::class, 'destroy'])->name('payments.destroy')->middleware('permission:payments.destroy');

    // Propiedades routes with specific permissions
    Route::get('propiedades', [PropertyController::class, 'index'])->name('propiedades.index')->middleware('permission:propiedades.index');
    Route::get('propiedades/create', [PropertyController::class, 'create'])->name('propiedades.create')->middleware('permission:propiedades.create');
    Route::post('propiedades', [PropertyController::class, 'store'])->name('propiedades.store')->middleware('permission:propiedades.store');
    Route::get('propiedades/{property}', [PropertyController::class, 'show'])->name('propiedades.show')->middleware('permission:propiedades.show');
    Route::get('propiedades/{property}/edit', [PropertyController::class, 'edit'])->name('propiedades.edit')->middleware('permission:propiedades.edit');
    Route::put('propiedades/{property}', [PropertyController::class, 'update'])->name('propiedades.update')->middleware('permission:propiedades.update');
    Route::delete('propiedades/{id}', [PropertyController::class, 'destroy'])->name('propiedades.destroy')->middleware('permission:propiedades.destroy');

    // Propietarios routes with specific permissions
    Route::get('propietarios', [PropietarioController::class, 'index'])->name('propietarios.index')->middleware('permission:propietarios.index');
    Route::get('propietarios/create', [PropietarioController::class, 'create'])->name('propietarios.create')->middleware('permission:propietarios.create');
    Route::post('propietarios', [PropietarioController::class, 'store'])->name('propietarios.store')->middleware('permission:propietarios.store');
    Route::get('propietarios/{propietario}', [PropietarioController::class, 'show'])->name('propietarios.show')->middleware('permission:propietarios.show');
    Route::get('propietarios/{propietario}/edit', [PropietarioController::class, 'edit'])->name('propietarios.edit')->middleware('permission:propietarios.edit');
    Route::put('propietarios/{propietario}', [PropietarioController::class, 'update'])->name('propietarios.update')->middleware('permission:propietarios.update');
    Route::delete('propietarios/{id}', [PropietarioController::class, 'destroy'])->name('propietarios.destroy')->middleware('permission:propietarios.destroy');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {
    Route::get('/password/change', [PasswordChangeController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [PasswordChangeController::class, 'changePassword'])->name('password.change.update');
});
