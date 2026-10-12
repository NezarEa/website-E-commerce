<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReviewController;
use App\Models\Product;

/**
 * Routes publiques (accessibles sans authentification)
 */

// Page d'accueil : Affiche des produits aléatoires actifs + catégories
Route::get('/', function () {
    // Récupère des produits actifs de manière aléatoire pour la page d'accueil
    $featuredProducts = Product::query()
        ->active()              // Uniquement les produits actifs
        ->inRandomOrder()       // Ordre aléatoire
        ->limit(8)              // Limite à 8 produits
        ->get();

    // Catégories distinctes disponibles pour la navigation
    $categories = Product::query()
        ->active()
        ->whereNotNull('category')
        ->where('category', '!=', '')
        ->distinct()
        ->orderBy('category')
        ->pluck('category');

    return view('home', [
        'featuredProducts' => $featuredProducts,
        'categories' => $categories,
    ]);
})->name('home');

// Liste de tous les produits (avec filtres, recherche, pagination)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Détails d'un produit spécifique (affichage, avis, ajout au panier)
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

/**
 * Routes protégées par authentification
 * Ces routes nécessitent que l'utilisateur soit connecté
 */

// Dashboard : Page d'accueil de l'utilisateur connecté avec statistiques
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/**
 * Groupe de routes nécessitant une authentification
 * Toutes les routes à l'intérieur nécessitent que l'utilisateur soit connecté
 */
Route::middleware('auth')->group(function () {
    // Routes de profil utilisateur (gestion du compte)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * Routes du panier (Cart)
     * Gestion complète du panier d'achat
     */
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');                    // Afficher le panier
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');        // Ajouter un produit au panier
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');   // Modifier la quantité d'un article
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy'); // Supprimer un article du panier
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');               // Vider complètement le panier

    /**
     * Routes des commandes (Orders)
     * Gestion des commandes et du processus de checkout
     */
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');             // Liste des commandes de l'utilisateur
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');        // Détails d'une commande spécifique
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');             // Page de checkout (paiement simulé)
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');             // Créer une nouvelle commande depuis le panier

    /**
     * Routes des avis produits (Reviews)
     * Gestion des notes et commentaires sur les produits
     */
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');   // Créer un avis sur un produit
    Route::patch('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');           // Modifier son propre avis
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');        // Supprimer son propre avis
});

/**
 * Routes d'authentification (login, register, password reset, etc.)
 * Inclus depuis le fichier auth.php
 */
require __DIR__.'/auth.php';

/**
 * Routes d'administration (login)
 */
Route::get('/admin/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [App\Http\Controllers\Auth\AdminAuthController::class, 'destroy'])->name('admin.logout');

/**
 * Routes d'administration (protégées par middleware admin)
 */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [App\Http\Controllers\AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [App\Http\Controllers\AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\AdminController::class, 'editProduct'])->name('products.edit');
    Route::patch('/products/{product}', [App\Http\Controllers\AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [App\Http\Controllers\AdminController::class, 'showOrder'])->name('orders.show');
    Route::get('/activity-logs', [App\Http\Controllers\AdminController::class, 'activityLogs'])->name('activity-logs');
    Route::get('/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('settings');
    Route::post('/fetch-products', [App\Http\Controllers\AdminController::class, 'fetchProducts'])->name('fetch-products');
    Route::patch('/users/{user}/make-admin', [App\Http\Controllers\AdminController::class, 'makeAdmin'])->name('users.make-admin');
    Route::patch('/users/{user}/remove-admin', [App\Http\Controllers\AdminController::class, 'removeAdmin'])->name('users.remove-admin');
    Route::delete('/users/{user}', [App\Http\Controllers\AdminController::class, 'destroy'])->name('users.destroy');
    Route::patch('/products/{product}/toggle-status', [App\Http\Controllers\AdminController::class, 'toggleProductStatus'])->name('products.toggle-status');
    Route::patch('/orders/{order}/update-status', [App\Http\Controllers\AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::post('/users/bulk-action', [App\Http\Controllers\AdminController::class, 'bulkActionUsers'])->name('users.bulk-action');
    Route::post('/users/export', [App\Http\Controllers\AdminController::class, 'exportUsers'])->name('users.export');
    Route::post('/orders/export', [App\Http\Controllers\AdminController::class, 'exportOrders'])->name('orders.export');
    Route::post('/activity-logs/export', [App\Http\Controllers\AdminController::class, 'exportActivityLogs'])->name('activity-logs.export');
    Route::patch('/settings', [App\Http\Controllers\AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/theme', [App\Http\Controllers\AdminController::class, 'updateTheme'])->name('settings.theme');
    Route::get('/notifications', [App\Http\Controllers\AdminController::class, 'getNotifications'])->name('notifications');
    Route::post('/notifications/send', [App\Http\Controllers\AdminController::class, 'sendNotification'])->name('notifications.send');
    Route::post('/settings/clear-cache', [App\Http\Controllers\AdminController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('/settings/optimize-database', [App\Http\Controllers\AdminController::class, 'optimizeDatabase'])->name('settings.optimize-database');
    Route::post('/settings/backup-database', [App\Http\Controllers\AdminController::class, 'backupDatabase'])->name('settings.backup-database');
});
