<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MyBookingsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ========== HOME PAGE ==========
Route::get('/', function () {
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('events.index');
})->name('home');

// ========== AUTHENTICATION ROUTES (GUEST ONLY) ==========
Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Forgot Password
    Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('password.request');
});

// ========== LOGOUT (AUTHENTICATED USERS) ==========
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ========== USER ROUTES (AUTHENTICATED) ==========
Route::middleware('auth')->group(function () {
    
    // ===== EVENTS =====
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/register', [EventController::class, 'register'])->name('events.register');
    Route::post('/events/{event}/book', [EventController::class, 'book'])->name('events.book');
    Route::get('/events/category/{category}', [EventController::class, 'byCategory'])->name('events.category');
    Route::get('/events/search', [EventController::class, 'search'])->name('events.search');
    
    // ===== USER BOOKINGS =====
    Route::prefix('my-bookings')->name('user.bookings.')->group(function () {
        Route::get('/', [MyBookingsController::class, 'index'])->name('index');
        Route::get('/export', [MyBookingsController::class, 'export'])->name('export');
        Route::get('/{booking}', [MyBookingsController::class, 'show'])->name('show');
        Route::get('/{booking}/edit', [MyBookingsController::class, 'edit'])->name('edit');
        Route::put('/{booking}', [MyBookingsController::class, 'update'])->name('update');
        Route::post('/{booking}/cancel', [MyBookingsController::class, 'cancel'])->name('cancel');
        Route::delete('/{booking}', [MyBookingsController::class, 'destroy'])->name('destroy');
        Route::get('/{booking}/ticket', [MyBookingsController::class, 'downloadTicket'])->name('ticket');
    });

    // ===== USER REGISTRATIONS (REDIRECT) =====
    Route::get('/my-registrations', function () {
        return redirect()->route('user.bookings.index');
    })->name('user.registrations');

    // ===== USER PROFILE =====
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::post('/photo', [ProfileController::class, 'updatePhoto'])->name('photo.update');
        Route::delete('/photo', [ProfileController::class, 'deletePhoto'])->name('photo.delete');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });
});

// ========== ADMIN ROUTES (AUTHENTICATED + ADMIN MIDDLEWARE) ==========
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // ===== DASHBOARD =====
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // ===== EVENTS MANAGEMENT =====
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [AdminEventController::class, 'index'])->name('index');
        Route::get('/create', [AdminEventController::class, 'create'])->name('create');
        Route::post('/', [AdminEventController::class, 'store'])->name('store');
        Route::get('/{event}', [AdminEventController::class, 'show'])->name('show');
        Route::get('/{event}/edit', [AdminEventController::class, 'edit'])->name('edit');
        Route::put('/{event}', [AdminEventController::class, 'update'])->name('update');
        Route::delete('/{event}', [AdminEventController::class, 'destroy'])->name('destroy');
        Route::post('/{event}/archive', [AdminEventController::class, 'archive'])->name('archive');
        Route::post('/{event}/restore', [AdminEventController::class, 'restore'])->name('restore');
    });
    
    // ===== CATEGORIES MANAGEMENT =====
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [AdminCategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
        Route::post('/{category}/archive', [AdminCategoryController::class, 'archive'])->name('archive');
        Route::post('/{category}/restore', [AdminCategoryController::class, 'restore'])->name('restore');
    });
    
    // ===== USERS MANAGEMENT =====
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', function () {
            return view('admin.users.index');
        })->name('index');
        // Ajoutez d'autres routes pour les utilisateurs si nécessaire
    });
});

// ========== FALLBACK REDIRECTS ==========
Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return redirect()->route('events.index');
    });
});

// ========== ROUTES DE TEST (À SUPPRIMER EN PRODUCTION) ==========
Route::middleware('auth')->group(function () {
    
    // Test de connexion et structure de la base de données
    Route::get('/test-db', function() {
        try {
            echo "<h2>Test de connexion à la base de données</h2>";
            
            // Test 1: Vérifier la connexion
            echo "<h3>1. Test de connexion à la base de données</h3>";
            $pdo = DB::connection()->getPdo();
            echo "✅ Connexion réussie<br><br>";
            
            // Test 2: Vérifier si la table MB_events existe
            echo "<h3>2. Vérification de la table MB_events</h3>";
            $tables = DB::select('SHOW TABLES');
            echo "📋 Tables dans la base de données:<br>";
            foreach($tables as $table) {
                $tableName = array_values((array)$table)[0];
                echo "- $tableName<br>";
            }
            echo "<br>";
            
            // Test 3: Vérifier la structure de la table MB_events
            if(DB::getSchemaBuilder()->hasTable('MB_events')) {
                echo "✅ Table MB_events existe<br><br>";
                
                $columns = DB::select('DESCRIBE MB_events');
                echo "📝 Colonnes dans MB_events:<br>";
                echo "<table border='1' cellpadding='5'>";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                foreach($columns as $column) {
                    echo "<tr>";
                    echo "<td>{$column->Field}</td>";
                    echo "<td>{$column->Type}</td>";
                    echo "<td>{$column->Null}</td>";
                    echo "<td>{$column->Key}</td>";
                    echo "<td>{$column->Default}</td>";
                    echo "</tr>";
                }
                echo "</table><br>";
            } else {
                echo "❌ Table MB_events n'existe PAS<br><br>";
            }
            
            // Test 4: Vérifier si la table MB_categories existe
            if(DB::getSchemaBuilder()->hasTable('MB_categories')) {
                echo "✅ Table MB_categories existe<br>";
                $categoriesCount = DB::table('MB_categories')->count();
                echo "📊 Nombre de catégories: $categoriesCount<br><br>";
                
                if($categoriesCount > 0) {
                    $categories = DB::table('MB_categories')->get();
                    echo "Liste des catégories:<br>";
                    echo "<table border='1' cellpadding='5'>";
                    echo "<tr><th>ID</th><th>Nom</th><th>Slug</th><th>Couleur</th><th>Icône</th></tr>";
                    foreach($categories as $cat) {
                        echo "<tr>";
                        echo "<td>{$cat->id}</td>";
                        echo "<td>{$cat->name}</td>";
                        echo "<td>{$cat->slug}</td>";
                        echo "<td style='background-color:{$cat->color};color:white;'>{$cat->color}</td>";
                        echo "<td><i class='fas fa-{$cat->icon}'></i> {$cat->icon}</td>";
                        echo "</tr>";
                    }
                    echo "</table><br>";
                }
            } else {
                echo "❌ Table MB_categories n'existe PAS<br><br>";
            }
            
            // Test 5: Vérifier le modèle Event
            echo "<br>🔍 Test du modèle Event:<br>";
            $eventModel = new \App\Models\Event();
            echo "- Nom de la table: " . $eventModel->getTable() . "<br>";
            echo "- Champs fillable: " . implode(', ', $eventModel->getFillable()) . "<br>";
            echo "- Champs guarded: " . implode(', ', $eventModel->getGuarded()) . "<br><br>";
            
            // Test 6: Compter les événements existants
            $eventsCount = \App\Models\Event::count();
            echo "📊 Nombre d'événements dans la base: $eventsCount<br><br>";
            
            if($eventsCount > 0) {
                $events = \App\Models\Event::with('category')->orderBy('id', 'desc')->limit(5)->get();
                echo "Derniers 5 événements:<br>";
                echo "<table border='1' cellpadding='5'>";
                echo "<tr><th>ID</th><th>Titre</th><th>Catégorie</th><th>Status</th><th>Prix</th><th>Capacité</th></tr>";
                foreach($events as $evt) {
                    echo "<tr>";
                    echo "<td>{$evt->id}</td>";
                    echo "<td>{$evt->title}</td>";
                    echo "<td>" . ($evt->category ? $evt->category->name : 'N/A') . "</td>";
                    echo "<td>{$evt->status}</td>";
                    echo "<td>" . ($evt->is_free ? 'Gratuit' : '$' . $evt->price) . "</td>";
                    echo "<td>{$evt->capacity}</td>";
                    echo "</tr>";
                }
                echo "</table><br>";
            }
            
            // Test 7: Vérifier l'utilisateur connecté
            if(auth()->check()) {
                echo "✅ Utilisateur authentifié<br>";
                echo "- ID utilisateur: " . auth()->id() . "<br>";
                echo "- Email: " . auth()->user()->email . "<br>";
                echo "- Nom: " . auth()->user()->name . "<br>";
                echo "- Admin: " . (auth()->user()->isAdmin() ? 'Oui' : 'Non') . "<br>";
            } else {
                echo "❌ Aucun utilisateur authentifié<br>";
            }
            
        } catch(\Exception $e) {
            echo "❌ Erreur: " . $e->getMessage() . "<br>";
            echo "Fichier: " . $e->getFile() . "<br>";
            echo "Ligne: " . $e->getLine() . "<br>";
        }
    });

    // Test de création d'événement
    Route::get('/test-create-event', function() {
        try {
            echo "<h2>Test de création d'événement</h2>";
            
            // Test 1: Vérifier la connexion
            echo "<h3>1. Test de connexion à la base de données</h3>";
            $pdo = DB::connection()->getPdo();
            echo "✅ Connexion réussie<br><br>";
            
            // Test 2: Vérifier les catégories
            echo "<h3>2. Vérification des catégories</h3>";
            $categories = DB::table('MB_categories')->get();
            if ($categories->isEmpty()) {
                echo "❌ Aucune catégorie trouvée. Veuillez créer une catégorie d'abord.<br><br>";
                echo "<a href='" . route('admin.categories.create') . "'>Créer une catégorie</a>";
                return;
            }
            echo "✅ " . $categories->count() . " catégorie(s) trouvée(s)<br>";
            foreach ($categories as $cat) {
                echo "- ID: {$cat->id}, Nom: {$cat->name}<br>";
            }
            $firstCategory = $categories->first();
            echo "<br>";
            
            // Test 3: Vérifier l'utilisateur
            echo "<h3>3. Vérification de l'utilisateur</h3>";
            if (!auth()->check()) {
                echo "❌ Aucun utilisateur connecté<br><br>";
                return;
            }
            echo "✅ Utilisateur connecté: " . auth()->user()->email . " (ID: " . auth()->id() . ")<br><br>";
            
            // Test 4: Création avec DB::table (méthode simple)
            echo "<h3>4. Test avec DB::table()->insertGetId()</h3>";
            try {
                $insertId = DB::table('MB_events')->insertGetId([
                    'title' => 'Test Event DB ' . now()->timestamp,
                    'slug' => 'test-event-db-' . now()->timestamp,
                    'description' => 'Ceci est un événement de test créé avec DB::table',
                    'category_id' => $firstCategory->id,
                    'user_id' => auth()->id(),
                    'start_date' => now()->addDays(1),
                    'end_date' => now()->addDays(2),
                    'place' => 'Test Place',
                    'price' => 50.00,
                    'is_free' => 0,
                    'capacity' => 100,
                    'available_seats' => 100,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                echo "✅ Événement créé avec succès via DB::table()<br>";
                echo "ID de l'événement: $insertId<br><br>";
            } catch (\Exception $e) {
                echo "❌ Erreur avec DB::table(): " . $e->getMessage() . "<br><br>";
            }
            
            // Test 5: Création avec le modèle Event
            echo "<h3>5. Test avec Model Event::create()</h3>";
            try {
                $event = \App\Models\Event::create([
                    'title' => 'Test Event Model ' . now()->timestamp,
                    'slug' => 'test-event-model-' . now()->timestamp,
                    'description' => 'Ceci est un événement de test créé avec le modèle Event',
                    'category_id' => $firstCategory->id,
                    'user_id' => auth()->id(),
                    'start_date' => now()->addDays(1),
                    'end_date' => now()->addDays(2),
                    'place' => 'Test Place',
                    'price' => 75.00,
                    'is_free' => 0,
                    'capacity' => 150,
                    'available_seats' => 150,
                    'status' => 'active',
                ]);
                echo "✅ Événement créé avec succès via Model::create()<br>";
                echo "ID de l'événement: {$event->id}<br>";
                echo "Titre: {$event->title}<br><br>";
            } catch (\Exception $e) {
                echo "❌ Erreur avec Model::create(): " . $e->getMessage() . "<br>";
                echo "Fichier: " . $e->getFile() . "<br>";
                echo "Ligne: " . $e->getLine() . "<br><br>";
            }
            
            // Test 6: Vérifier les événements créés
            echo "<h3>6. Vérification des événements dans la base</h3>";
            $events = DB::table('MB_events')->orderBy('id', 'desc')->limit(5)->get();
            echo "Derniers 5 événements créés:<br>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Titre</th><th>Status</th><th>Created At</th></tr>";
            foreach ($events as $evt) {
                echo "<tr>";
                echo "<td>{$evt->id}</td>";
                echo "<td>{$evt->title}</td>";
                echo "<td>{$evt->status}</td>";
                echo "<td>{$evt->created_at}</td>";
                echo "</tr>";
            }
            echo "</table><br>";
            
        } catch (\Exception $e) {
            echo "<h3>❌ ERREUR GÉNÉRALE</h3>";
            echo "Message: " . $e->getMessage() . "<br>";
            echo "Fichier: " . $e->getFile() . "<br>";
            echo "Ligne: " . $e->getLine() . "<br>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    });

    // Test de création de catégorie
    Route::get('/test-create-category', function() {
        try {
            echo "<h2>Test de création de catégorie</h2>";
            
            // Test 1: Vérifier la connexion
            echo "<h3>1. Test de connexion à la base de données</h3>";
            $pdo = DB::connection()->getPdo();
            echo "✅ Connexion réussie<br><br>";
            
            // Test 2: Vérifier si la table MB_categories existe
            echo "<h3>2. Vérification de la table MB_categories</h3>";
            if (!DB::getSchemaBuilder()->hasTable('MB_categories')) {
                echo "❌ La table MB_categories n'existe pas!<br><br>";
                return;
            }
            echo "✅ Table MB_categories existe<br>";
            
            // Afficher la structure de la table
            $columns = DB::select('DESCRIBE MB_categories');
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
            foreach ($columns as $column) {
                echo "<tr>";
                echo "<td>{$column->Field}</td>";
                echo "<td>{$column->Type}</td>";
                echo "<td>{$column->Null}</td>";
                echo "<td>{$column->Key}</td>";
                echo "<td>{$column->Default}</td>";
                echo "</tr>";
            }
            echo "</table><br>";
            
            // Test 3: Création avec DB::table (méthode simple)
            echo "<h3>3. Test avec DB::table()->insertGetId()</h3>";
            try {
                $categoryId = DB::table('MB_categories')->insertGetId([
                    'name' => 'Test Catégorie DB ' . now()->timestamp,
                    'slug' => 'test-category-db-' . now()->timestamp,
                    'description' => 'Ceci est une catégorie de test créée avec DB::table',
                    'color' => '#8b5cf6',
                    'icon' => 'music',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                echo "✅ Catégorie créée avec succès via DB::table()<br>";
                echo "ID de la catégorie: $categoryId<br><br>";
            } catch (\Exception $e) {
                echo "❌ Erreur avec DB::table(): " . $e->getMessage() . "<br>";
                echo "Fichier: " . $e->getFile() . " (Ligne: " . $e->getLine() . ")<br><br>";
            }
            
            // Test 4: Création avec le modèle Category
            echo "<h3>4. Test avec Model Category::create()</h3>";
            try {
                $category = \App\Models\Category::create([
                    'name' => 'Test Catégorie Model ' . now()->timestamp,
                    'slug' => 'test-category-model-' . now()->timestamp,
                    'description' => 'Ceci est une catégorie de test créée avec le modèle Category',
                    'color' => '#ec4899',
                    'icon' => 'football',
                ]);
                echo "✅ Catégorie créée avec succès via Model::create()<br>";
                echo "ID de la catégorie: {$category->id}<br>";
                echo "Nom: {$category->name}<br><br>";
            } catch (\Exception $e) {
                echo "❌ Erreur avec Model::create(): " . $e->getMessage() . "<br>";
                echo "Fichier: " . $e->getFile() . " (Ligne: " . $e->getLine() . ")<br><br>";
            }
            
            // Test 5: Vérifier les catégories créées
            echo "<h3>5. Vérification des catégories dans la base</h3>";
            $categories = DB::table('MB_categories')->orderBy('id', 'desc')->limit(5)->get();
            echo "Dernières 5 catégories créées:<br>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Nom</th><th>Slug</th><th>Couleur</th><th>Icône</th><th>Created At</th></tr>";
            foreach ($categories as $cat) {
                echo "<tr>";
                echo "<td>{$cat->id}</td>";
                echo "<td>{$cat->name}</td>";
                echo "<td>{$cat->slug}</td>";
                echo "<td style='background-color:{$cat->color};color:white;'>{$cat->color}</td>";
                echo "<td><i class='fas fa-{$cat->icon}'></i> {$cat->icon}</td>";
                echo "<td>{$cat->created_at}</td>";
                echo "</tr>";
            }
            echo "</table><br>";
            
        } catch (\Exception $e) {
            echo "<h3>❌ ERREUR GÉNÉRALE</h3>";
            echo "Message: " . $e->getMessage() . "<br>";
            echo "Fichier: " . $e->getFile() . "<br>";
            echo "Ligne: " . $e->getLine() . "<br>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    });
});
// Admin Users Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Users Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    
});