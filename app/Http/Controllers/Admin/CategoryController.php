<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Afficher la liste des catégories
     */
    public function index()
    {
        $categories = Category::withCount('events')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Enregistrer une nouvelle catégorie
     */
    public function store(Request $request)
    {
        Log::info('=== DÉBUT CRÉATION CATÉGORIE ===');
        Log::info('Données reçues:', $request->all());
        
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:MB_categories,name',
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Cette catégorie existe déjà.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
            'color.regex' => 'La couleur doit être au format hexadécimal (ex: #8b5cf6).',
        ]);

        Log::info('Validation réussie');

        try {
            // Créer le slug à partir du nom
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $count = 1;
            
            // Vérifier si le slug existe déjà et le rendre unique
            while (Category::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            
            Log::info('Slug créé:', ['slug' => $slug]);

            // Préparer les données pour l'insertion
            $categoryData = [
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'color' => $validated['color'] ?? '#8b5cf6',
                'icon' => $validated['icon'] ?? 'calendar',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            Log::info('Données préparées:', $categoryData);

            // MÉTHODE 1: Essayer avec DB::table d'abord (plus fiable)
            Log::info('Tentative avec DB::table...');
            $categoryId = DB::table('MB_categories')->insertGetId($categoryData);
            Log::info('✅ Catégorie créée avec DB::table', ['id' => $categoryId]);
            
            // Vérifier que la catégorie existe vraiment
            $checkCategory = DB::table('MB_categories')->where('id', $categoryId)->first();
            if ($checkCategory) {
                Log::info('✅ Catégorie vérifiée dans la DB:', (array)$checkCategory);
            } else {
                Log::error('❌ Catégorie NON trouvée après insertion!');
            }

            return redirect()->route('admin.categories.index')
                ->with('success', 'Catégorie créée avec succès! (ID: ' . $categoryId . ')');

        } catch (\Exception $e) {
            Log::error('❌ ERREUR lors de la création:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de la catégorie: ' . $e->getMessage());
        }
    }

    /**
     * Afficher une catégorie spécifique
     */
    public function show(Category $category)
    {
        $category->load(['events' => function($query) {
            $query->orderBy('start_date', 'desc');
        }]);
        
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Afficher le formulaire de modification
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Mettre à jour une catégorie
     */
    public function update(Request $request, Category $category)
    {
        Log::info('=== DÉBUT MISE À JOUR CATÉGORIE ===');
        Log::info('Catégorie ID:', ['id' => $category->id]);
        Log::info('Données reçues:', $request->all());
        
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:MB_categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'icon' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Cette catégorie existe déjà.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
            'color.regex' => 'La couleur doit être au format hexadécimal (ex: #8b5cf6).',
        ]);

        try {
            // Mettre à jour le slug si le nom a changé
            if ($validated['name'] !== $category->name) {
                $slug = Str::slug($validated['name']);
                $originalSlug = $slug;
                $count = 1;
                
                while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                
                $validated['slug'] = $slug;
                Log::info('Nouveau slug créé:', ['slug' => $slug]);
            }

            // Définir des valeurs par défaut si non fournies
            if (!isset($validated['color']) || empty($validated['color'])) {
                $validated['color'] = $category->color ?? '#8b5cf6';
            }
            
            if (!isset($validated['icon']) || empty($validated['icon'])) {
                $validated['icon'] = $category->icon ?? 'calendar';
            }

            // Mettre à jour la catégorie
            $category->update($validated);
            
            Log::info('✅ Catégorie mise à jour avec succès');

            return redirect()->route('admin.categories.index')
                ->with('success', 'Catégorie mise à jour avec succès!');

        } catch (\Exception $e) {
            Log::error('❌ ERREUR lors de la mise à jour:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer une catégorie
     */
    public function destroy(Category $category)
    {
        Log::info('=== DÉBUT SUPPRESSION CATÉGORIE ===');
        Log::info('Catégorie ID:', ['id' => $category->id, 'name' => $category->name]);
        
        try {
            // Vérifier si la catégorie est utilisée par des événements
            $eventsCount = $category->events()->count();
            
            if ($eventsCount > 0) {
                Log::warning('Catégorie utilisée par des événements', ['events_count' => $eventsCount]);
                
                return redirect()->route('admin.categories.index')
                    ->with('error', "Impossible de supprimer cette catégorie car elle contient $eventsCount événement(s).");
            }

            // Supprimer la catégorie
            $category->delete();
            
            Log::info('✅ Catégorie supprimée avec succès');

            return redirect()->route('admin.categories.index')
                ->with('success', 'Catégorie supprimée avec succès!');

        } catch (\Exception $e) {
            Log::error('❌ ERREUR lors de la suppression:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Archiver une catégorie (optionnel)
     */
    public function archive(Category $category)
    {
        try {
            $category->update(['status' => 'archived']);
            
            return redirect()->route('admin.categories.index')
                ->with('success', 'Catégorie archivée avec succès!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de l\'archivage: ' . $e->getMessage());
        }
    }

    /**
     * Restaurer une catégorie archivée (optionnel)
     */
    public function restore(Category $category)
    {
        try {
            $category->update(['status' => 'active']);
            
            return redirect()->route('admin.categories.index')
                ->with('success', 'Catégorie restaurée avec succès!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la restauration: ' . $e->getMessage());
        }
    }
}