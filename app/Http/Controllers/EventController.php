<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Afficher la liste des événements
     */
    public function index(Request $request)
    {
        // Récupérer toutes les catégories
        $categories = Category::all();
        
        // Filtrer les événements
        $query = Event::with('category', 'creator')
            ->where('status', 'active')
            ->where('start_date', '>=', now());
        
        // Filtre par recherche (texte)
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('place', 'like', "%{$searchTerm}%")
                  ->orWhereHas('category', function($q) use ($searchTerm) {
                      $q->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }
        
        // Filtre par catégorie
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }
        
        // Filtre par prix
        if ($request->has('price')) {
            if ($request->price == 'free') {
                $query->where('is_free', true);
            } elseif ($request->price == 'paid') {
                $query->where('is_free', false);
            }
        }
        
        // Filtre par date
        if ($request->has('date')) {
            if ($request->date == 'today') {
                $query->whereDate('start_date', today());
            } elseif ($request->date == 'week') {
                $query->whereBetween('start_date', [now(), now()->addWeek()]);
            } elseif ($request->date == 'month') {
                $query->whereBetween('start_date', [now(), now()->addMonth()]);
            }
        }
        
        // Trier les événements
        $sort = $request->get('sort', 'date_asc');
        switch ($sort) {
            case 'date_desc':
                $query->orderBy('start_date', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('available_seats', 'asc');
                break;
            default:
                $query->orderBy('start_date', 'asc');
        }
        
        $events = $query->paginate(12);
        
        return view('events.index', compact('events', 'categories'));
    }
    
    /**
     * Afficher un événement spécifique
     */
    public function show(Event $event)
    {
        $event->load('category', 'creator', 'registrations.user');
        
        // Vérifier si l'utilisateur est déjà inscrit
        $isRegistered = false;
        $userRegistration = null;
        
        if (Auth::check()) {
            $userRegistration = $event->registrations()
                ->where('user_id', Auth::id())
                ->where('status', 'confirmed')
                ->first();
            
            $isRegistered = !is_null($userRegistration);
        }
        
        // Événements similaires
        $similarEvents = Event::with('category')
            ->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->where('status', 'active')
            ->where('start_date', '>=', now())
            ->limit(3)
            ->get();
        
        return view('events.show', compact('event', 'isRegistered', 'similarEvents', 'userRegistration'));
    }
    
    /**
     * S'inscrire à un événement
     */
    public function register(Request $request, Event $event)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour vous inscrire.');
        }
        
        // Vérifier si l'événement a des places disponibles
        if ($event->available_seats <= 0) {
            return back()->with('error', 'Désolé, cet événement est complet.');
        }
        
        // Vérifier si l'utilisateur est déjà inscrit
        $existingRegistration = Registration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->where('status', 'confirmed')
            ->first();
        
        if ($existingRegistration) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }
        
        // Créer l'inscription
        $registration = Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'tickets_count' => 1, // Default to 1 ticket
            'status' => 'confirmed',
            'booking_reference' => 'BK-' . strtoupper(Str::random(10)),
        ]);
        
        // Mettre à jour les places disponibles
        $event->decrement('available_seats', 1);
        
        // Rediriger vers My Bookings avec message de succès
        return redirect()->route('user.bookings.index')
            ->with('success', 'Réservation réussie ! Votre référence: ' . $registration->booking_reference);
    }
    
    /**
     * Réserver un événement avec plus de détails
     */
    public function book(Request $request, Event $event)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vous devez être connecté pour réserver un événement.');
        }

        // Valider les données avec validation dynamique
        $request->validate([
            'tickets_count' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($event) {
                    if ($value > $event->available_seats) {
                        $fail("Seulement {$event->available_seats} places disponibles.");
                    }
                },
            ],
            'special_requests' => 'nullable|string|max:500',
        ]);

        // Vérifier s'il y a assez de places disponibles
        if ($event->available_seats < $request->tickets_count) {
            return back()->withInput()->with('error', 
                'Pas assez de places disponibles. Seulement ' . 
                $event->available_seats . ' places restantes.'
            );
        }

        // Vérifier si l'utilisateur a déjà une réservation pour cet événement
        $existing = Registration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        // Si une réservation existe déjà
        if ($existing) {
            // Si elle est annulée, la réactiver
            if ($existing->status === 'cancelled') {
                // Vérifier à nouveau s'il y a assez de places
                if ($event->available_seats < $request->tickets_count) {
                    return back()->withInput()->with('error', 
                        'Pas assez de places disponibles. Seulement ' . 
                        $event->available_seats . ' places restantes.'
                    );
                }

                // Réactiver la réservation
                $existing->update([
                    'status' => 'confirmed',
                    'tickets_count' => $request->tickets_count,
                    'special_requests' => $request->special_requests,
                ]);

                // Décrémenter les places disponibles
                $event->decrement('available_seats', $request->tickets_count);

                return redirect()->route('user.bookings.index')
                    ->with('success', 'Réservation réactivée avec succès !');
            }

            // Si elle est déjà confirmée
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

        // Créer une nouvelle réservation
        $registration = Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'tickets_count' => $request->tickets_count,
            'special_requests' => $request->special_requests,
            'status' => 'confirmed',
            'booking_reference' => 'BK-' . strtoupper(Str::random(10)),
        ]);

        // Mettre à jour les places disponibles
        $event->decrement('available_seats', $request->tickets_count);

        return redirect()->route('user.bookings.index')
            ->with('success', 'Réservation effectuée avec succès !');
    }
    
    /**
     * Afficher les événements par catégorie
     */
    public function byCategory(Category $category)
    {
        $categories = Category::all();
        
        $events = Event::with('category', 'creator')
            ->where('category_id', $category->id)
            ->where('status', 'active')
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->paginate(12);
        
        return view('events.index', compact('events', 'categories'));
    }
    
    /**
     * Rechercher des événements
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }
}