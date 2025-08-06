<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - INSOLVA
|--------------------------------------------------------------------------
|
| Rutas para el sitio web corporativo de INSOLVA
| Consultora de optimización de procesos industriales
|
*/

// Página principal
Route::get('/', function () {
    return view('pages.inicio');
})->name('inicio');

// Servicios
Route::get('/servicios', function () {
    return view('pages.servicios');
})->name('servicios');

// Nosotros
Route::get('/nosotros', function () {
    return view('pages.nosotros');
})->name('nosotros');

// Casos de éxito
Route::get('/casos', function () {
    return view('pages.casos');
})->name('casos');

// Metodología
Route::get('/metodologia', function () {
    return view('pages.metodologia');
})->name('metodologia');

// Blog/Recursos
Route::get('/blog', function () {
    return view('pages.blog');
})->name('blog');

// Contacto
Route::get('/contacto', function () {
    return view('pages.contacto');
})->name('contacto');

// Procesar formulario de contacto
Route::post('/contacto', function () {
    // TODO: Implementar lógica de contacto
    return back()->with('success', 'Mensaje enviado correctamente. Nos contactaremos pronto.');
})->name('contacto.enviar');
