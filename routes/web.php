<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/nosotros', [PageController::class, 'nosotros'])->name('nosotros');
Route::get('/tienda', [PageController::class, 'tienda'])->name('tienda');
Route::get('/tienda/{slug}', [PageController::class, 'product'])->name('product.detail');
Route::get('/carrito', [PageController::class, 'cart'])->name('cart');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogPost'])->name('blog.detail');
Route::get('/contacto', [PageController::class, 'contact'])->name('contact');
Route::get('/politicas', [PageController::class, 'policies'])->name('policies');

Route::post('/cotizacion', [PageController::class, 'storeQuote'])->name('quote.store');
Route::post('/libro-reclamaciones', [PageController::class, 'storeClaim'])->name('claim.store');
// GET /libro-reclamaciones → redirige a /contacto (Google lo rastreó como 4xx porque solo existía POST)
Route::get('/libro-reclamaciones', function () {
    return redirect()->to('/contacto#libro-reclamaciones', 301);
})->name('libro-reclamaciones.get');

// ── Redirects 301 para productos eliminados (evita 404 en Google Search Console) ──
Route::get('/tienda/oasis-confort-web', function () {
    return redirect()->route('tienda', [], 301);
});
Route::get('/tienda/mesa-comedor-sahara', function () {
    return redirect()->route('tienda', [], 301);
});
// Bloquear rutas de escaneo de bots comunes
Route::get('/cgi-bin/{any?}', function () {
    abort(404);
})->where('any', '.*');

// Checkout routes (accessible by guests and logged-in customers)
Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');
Route::post('/checkout/process', [PageController::class, 'processCheckout'])->name('checkout.process');

// PDF invoice download route (secured via owner check in controller)
Route::get('/pedidos/{order_number}/pdf', [PageController::class, 'downloadOrderPdf'])->name('pedidos.pdf');

// Customer Logout Route
Route::post('/logout-customer', function () {
    auth('customers')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('home');
})->name('clientes.logout');

// Login redirect fallback for auth middleware
Route::get('/login', function () {
    return redirect()->route('filament.clientes.auth.login');
})->name('login');
