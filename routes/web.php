<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

// ===== PAGES PUBLIQUES =====
Route::get('/', [App\Http\Controllers\AccueilController::class, 'index'])->name('accueil');

// Catalogue public avec publications actives
Route::get('/catalogue', [App\Http\Controllers\CatalogueController::class, 'index'])->name('catalogue');
Route::get('/catalogue/{publication}', [App\Http\Controllers\CatalogueController::class, 'show'])->name('catalogue.show');
Route::get('/api/catalogue/search', [App\Http\Controllers\CatalogueController::class, 'search'])->name('catalogue.search');

// API pour sous-catégories (rate limit: 100 requêtes/minute)
Route::middleware('throttle:100,1')->group(function () {
    Route::get('/api/subcategories/{category}', function ($categoryId) {
        return \App\Models\Subcategory::where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('name')
            ->select('id', 'name')
            ->get();
    });
});

// API pour tracking des publicités (rate limit: 60 requêtes/minute pour éviter abus)
Route::middleware('throttle:60,1')->group(function () {
    Route::post('/api/advertisements/{advertisement}/view', function (\App\Models\Advertisement $advertisement) {
        $advertisement->incrementViews();
        return response()->json(['success' => true]);
    })->name('advertisements.track.view');

    Route::post('/api/advertisements/{advertisement}/click', function (\App\Models\Advertisement $advertisement) {
        $advertisement->incrementClicks();
        return response()->json(['success' => true]);
    })->name('advertisements.track.click');
});

// API pour Unsplash templates
Route::get('/api/unsplash/photos', function (Illuminate\Http\Request $request) {
    $collectionId = $request->query('collection_id');
    $perPage = $request->query('per_page', 12);
    
    if (!$collectionId) {
        return response()->json([]);
    }
    
    try {
        $client = new \GuzzleHttp\Client();
        $accessKey = config('services.unsplash.access_key');
        
        $response = $client->get("https://api.unsplash.com/collections/{$collectionId}/photos", [
            'query' => [
                'per_page' => $perPage,
                'orientation' => 'landscape'
            ],
            'headers' => [
                'Authorization' => "Client-ID {$accessKey}"
            ]
        ]);
        
        return response()->json(json_decode($response->getBody(), true));
    } catch (\Exception $e) {
        return response()->json([]);
    }
})->name('unsplash.photos');

// ===== AUTHENTIFICATION PERSONNALISÉE =====
Route::middleware('guest')->group(function () {
    // Connexion (alias de login)
    Route::get('/connexion', function () {
        return view('auth.connexion');
    })->name('login');
    
    Route::post('/connexion', [AuthenticatedSessionController::class, 'store']);
    
    // Inscription (alias de register)
    Route::get('/inscription', function () {
        return view('auth.inscription');
    })->name('register');
    
    Route::post('/inscription', [RegisteredUserController::class, 'store']);
});

// ===== DASHBOARD SELON ROLE =====
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        // Redirection selon le rôle
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'gestionnaire' => redirect()->route('gestionnaire.dashboard'),
            'vendeur' => redirect()->route('vendeur.dashboard'),
            default => redirect()->route('accueil'),
        };
    })->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== ESPACE ADMIN =====
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion utilisateurs
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/{user}/toggle-status', [App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
    
    // Gestion publications
    Route::resource('publications', App\Http\Controllers\Admin\PublicationController::class);
    Route::post('/publications/{publication}/validate', [App\Http\Controllers\Admin\PublicationController::class, 'validate'])->name('publications.validate');
    Route::post('/publications/{publication}/reject', [App\Http\Controllers\Admin\PublicationController::class, 'reject'])->name('publications.reject');
    
    // Gestion paiements
    Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class);
    // Note: submitProof retiré - les admins VALIDENT, ne soumettent pas de preuves
    Route::post('/payments/{payment}/validate', [App\Http\Controllers\Admin\PaymentController::class, 'validate'])->name('payments.validate');
    Route::post('/payments/{payment}/reject', [App\Http\Controllers\Admin\PaymentController::class, 'reject'])->name('payments.reject');
    
    // Gestion catégories et sous-catégories
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::patch('/categories/{category}/toggle', [App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])->name('categories.toggle');
    
    // Sous-catégories
    Route::get('/categories/{category}/subcategories', [App\Http\Controllers\Admin\CategoryController::class, 'showSubcategories'])->name('categories.subcategories');
    Route::post('/categories/{category}/subcategories', [App\Http\Controllers\Admin\CategoryController::class, 'storeSubcategory'])->name('categories.subcategories.store');
    Route::put('/subcategories/{subcategory}', [App\Http\Controllers\Admin\CategoryController::class, 'updateSubcategory'])->name('subcategories.update');
    Route::delete('/subcategories/{subcategory}', [App\Http\Controllers\Admin\CategoryController::class, 'destroySubcategory'])->name('subcategories.destroy');
    
    // API AJAX pour récupérer les sous-catégories
    Route::get('/api/categories/{category}/subcategories', [App\Http\Controllers\Admin\CategoryController::class, 'getSubcategories'])->name('api.categories.subcategories');
    
    // Gestion des tarifs publicitaires
    Route::resource('advertisement-prices', App\Http\Controllers\Admin\AdvertisementPriceController::class);
    
    // Gestion des publicités
    Route::resource('advertisements', App\Http\Controllers\Admin\AdvertisementController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('/advertisements/{advertisement}/validate', [App\Http\Controllers\Admin\AdvertisementController::class, 'validate'])->name('advertisements.validate');
    Route::post('/advertisements/{advertisement}/reject', [App\Http\Controllers\Admin\AdvertisementController::class, 'reject'])->name('advertisements.reject');
    Route::post('/advertisements/{advertisement}/activate', [App\Http\Controllers\Admin\AdvertisementController::class, 'activate'])->name('advertisements.activate');
    Route::post('/advertisements/{advertisement}/deactivate', [App\Http\Controllers\Admin\AdvertisementController::class, 'deactivate'])->name('advertisements.deactivate');
});

// ===== ESPACE GESTIONNAIRE =====
Route::middleware(['auth', 'verified', 'role:gestionnaire'])->prefix('gestionnaire')->name('gestionnaire.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Gestionnaire\DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD complet publications
    Route::get('/publications', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'index'])->name('publications.index');
    Route::get('/publications/create', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'create'])->name('publications.create');
    Route::post('/publications', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'store'])->name('publications.store');
    Route::get('/publications/{publication}', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'show'])->name('publications.show');
    Route::get('/publications/{publication}/edit', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'edit'])->name('publications.edit');
    Route::put('/publications/{publication}', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'update'])->name('publications.update');
    Route::delete('/publications/{publication}', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'destroy'])->name('publications.destroy');
    Route::post('/publications/{publication}/validate', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'validate'])->name('publications.validate');
    Route::post('/publications/{publication}/reject', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'reject'])->name('publications.reject');
    
    // AJAX - Vérifier si c'est la première publication d'un vendeur
    Route::get('/check-first-publication/{user}', [App\Http\Controllers\Gestionnaire\PublicationController::class, 'checkFirstPublication'])->name('check-first-publication');
    
    // Gestion des paiements (validation/rejet)
    Route::get('/payments', [App\Http\Controllers\Gestionnaire\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [App\Http\Controllers\Gestionnaire\PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/submit-proof', [App\Http\Controllers\Gestionnaire\PaymentController::class, 'submitProof'])->name('payments.submit-proof');
    Route::post('/payments/{payment}/validate', [App\Http\Controllers\Gestionnaire\PaymentController::class, 'validate'])->name('payments.validate');
    Route::post('/payments/{payment}/reject', [App\Http\Controllers\Gestionnaire\PaymentController::class, 'reject'])->name('payments.reject');
    
    // Gestion des publicités (validation)
    Route::get('/advertisements', [App\Http\Controllers\Gestionnaire\AdvertisementController::class, 'index'])->name('advertisements.index');
    Route::get('/advertisements/{advertisement}', [App\Http\Controllers\Gestionnaire\AdvertisementController::class, 'show'])->name('advertisements.show');
    Route::post('/advertisements/{advertisement}/validate', [App\Http\Controllers\Gestionnaire\AdvertisementController::class, 'validate'])->name('advertisements.validate');
    Route::post('/advertisements/{advertisement}/reject', [App\Http\Controllers\Gestionnaire\AdvertisementController::class, 'reject'])->name('advertisements.reject');
    Route::post('/advertisements/{advertisement}/activate', [App\Http\Controllers\Gestionnaire\AdvertisementController::class, 'activate'])->name('advertisements.activate');
    Route::post('/advertisements/{advertisement}/deactivate', [App\Http\Controllers\Gestionnaire\AdvertisementController::class, 'deactivate'])->name('advertisements.deactivate');
    Route::delete('/advertisements/{advertisement}', [App\Http\Controllers\Gestionnaire\AdvertisementController::class, 'destroy'])->name('advertisements.destroy');
});

// ===== ESPACE VENDEUR =====
// ✅ SÉCURISÉ : Gestionnaires peuvent accéder pour gérer LEURS PROPRES publications/paiements
// Le contrôleur filtre TOUJOURS par Auth::id(), donc chaque user ne voit que SES données
Route::middleware(['auth', 'verified', 'role:vendeur,gestionnaire'])->prefix('vendeur')->name('vendeur.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Vendeur\DashboardController::class, 'index'])->name('dashboard');
    
    // Mes publications
    Route::get('/publications', [App\Http\Controllers\Vendeur\PublicationController::class, 'index'])->name('publications.index');
    Route::get('/publications/create', [App\Http\Controllers\Vendeur\PublicationController::class, 'create'])->name('publications.create');
    Route::post('/publications', [App\Http\Controllers\Vendeur\PublicationController::class, 'store'])->name('publications.store');
    Route::get('/publications/{publication}', [App\Http\Controllers\Vendeur\PublicationController::class, 'show'])->name('publications.show');
    Route::get('/publications/{publication}/edit', [App\Http\Controllers\Vendeur\PublicationController::class, 'edit'])->name('publications.edit');
    Route::put('/publications/{publication}', [App\Http\Controllers\Vendeur\PublicationController::class, 'update'])->name('publications.update');
    Route::delete('/publications/{publication}', [App\Http\Controllers\Vendeur\PublicationController::class, 'destroy'])->name('publications.destroy');
    
    // Paiements
    Route::get('/payments', [App\Http\Controllers\Vendeur\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{publication}', [App\Http\Controllers\Vendeur\PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{publication}', [App\Http\Controllers\Vendeur\PaymentController::class, 'store'])->name('payments.store');
    
    // Mes publicités
    Route::resource('advertisements', App\Http\Controllers\Vendeur\AdvertisementController::class);
});

require __DIR__.'/auth.php';
