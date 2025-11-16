<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SearchController;

// Elimina esta línea duplicada:
// Route::get('/', function () { return view('home'); });

// Rutas principales
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/nosotros', [AboutController::class, 'index'])->name('about');
Route::get('/contacto', [ContactController::class, 'index'])->name('contact');

// Rutas de eventos
Route::get('/eventos', [EventController::class, 'index'])->name('events.index');
Route::get('/eventos/{id}', [EventController::class, 'show'])->name('events.show');

// Rutas de productos
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{id}', [ProductController::class, 'show'])->name('products.show');

// Rutas de blog/posts
Route::get('/blog', [PostController::class, 'index'])->name('posts.index');
Route::get('/blog/{id}', [PostController::class, 'show'])->name('posts.show');

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas de perfil de usuario
Route::get('/perfil', [ProfileController::class, 'index'])->name('profile');
Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
Route::get('/guardados', [ProfileController::class, 'savedItems'])->name('saved.items');

// Rutas de carrito de compras
Route::get('/carrito', [CartController::class, 'index'])->name('cart');
Route::post('/carrito/agregar/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/carrito/eliminar/{itemId}', [CartController::class, 'remove'])->name('cart.remove');

// Ruta de búsqueda
Route::get('/buscar', [SearchController::class, 'index'])->name('search');

// Rutas adicionales para páginas estáticas
Route::get('/terminos', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/privacidad', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('/mapa-sitio', function () {
    return view('pages.sitemap');
})->name('sitemap');