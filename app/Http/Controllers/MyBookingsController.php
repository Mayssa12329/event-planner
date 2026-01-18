<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyBookingsController extends Controller
{
    /**
     * Afficher toutes les réservations
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Charger les réservations avec l'événement et ses relations
        $query = $user->registrations()
                    ->with(['event' => function($query) {
                        $query->with('category');
                    }])
                    ->latest();
        
        // Filtrer selon le paramètre
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'past':
                    $query->whereHas('event', function($q) {
                        $q->where('start_date', '<', now());
                    });
                    break;
                case 'cancelled':
                    $query->where('status', 'cancelled');
                    break;
                case 'upcoming':
                default:
                    $query->where('status', 'confirmed')
                          ->whereHas('event', function($q) {
                              $q->where('start_date', '>=', now());
                          });
                    break;
            }
        } else {
            // Par défaut, afficher les réservations à venir
            $query->where('status', 'confirmed')
                  ->whereHas('event', function($q) {
                      $q->where('start_date', '>=', now());
                  });
        }
        
        $bookings = $query->paginate(10);
        
        // Calculer les statistiques
        $totalBookings = $user->registrations()->where('status', 'confirmed')->count();
        $confirmedBookings = $user->registrations()->where('status', 'confirmed')->count();
        $upcomingBookings = $user->registrations()
            ->where('status', 'confirmed')
            ->whereHas('event', function($q) {
                $q->where('start_date', '>=', now());
            })
            ->count();
        $cancelledBookings = $user->registrations()->where('status', 'cancelled')->count();
        
        return view('user.bookings.index', compact(
            'bookings',
            'totalBookings',
            'confirmedBookings',
            'upcomingBookings',
            'cancelledBookings'
        ));
    }
    
    /**
     * Afficher les détails d'une réservation
     */
    public function show(Registration $booking)
    {
        // Vérifier que la réservation appartient à l'utilisateur
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        
        $booking->load(['event.category', 'event.creator']);
        
        return view('user.bookings.show', compact('booking'));
    }
    
    /**
     * Afficher le formulaire de modification
     */
    public function edit(Registration $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        
        if ($booking->status !== 'confirmed') {
            return redirect()->route('user.bookings.index')
                ->with('error', 'Vous ne pouvez pas modifier une réservation annulée.');
        }
        
        $booking->load('event');
        
        return view('user.bookings.edit', compact('booking'));
    }
    
    /**
     * Mettre à jour une réservation
     */
    public function update(Request $request, Registration $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        
        if ($booking->status !== 'confirmed') {
            return redirect()->route('user.bookings.index')
                ->with('error', 'Vous ne pouvez pas modifier une réservation annulée.');
        }
        
        // Vérifier si l'événement existe encore
        if (!$booking->event) {
            return back()->with('error', 'Cet événement n\'existe plus.');
        }
        
        // Calculer le maximum de tickets disponibles (places actuelles + tickets déjà réservés)
        $maxAvailable = $booking->event->available_seats + $booking->tickets_count;
        
        $validated = $request->validate([
            'tickets_count' => "required|integer|min:1|max:{$maxAvailable}",
            'special_requests' => 'nullable|string|max:500',
        ], [
            'tickets_count.max' => "Maximum {$maxAvailable} tickets available (including your current booking).",
        ]);
        
        // Calculer la différence de tickets
        $ticketDifference = $validated['tickets_count'] - $booking->tickets_count;
        
        // Si augmentation, vérifier si assez de places disponibles
        if ($ticketDifference > 0) {
            if ($booking->event->available_seats < $ticketDifference) {
                return back()->withInput()->with('error', 
                    'Pas assez de places disponibles. Seulement ' . 
                    ($booking->event->available_seats + $booking->tickets_count) . 
                    ' places disponibles au total.'
                );
            }
        }
        
        // Mettre à jour la réservation
        $booking->update($validated);
        
        // Ajuster les places disponibles
        if ($ticketDifference !== 0) {
            // Si ticketDifference est positif (augmentation), on décrémente
            // Si ticketDifference est négatif (réduction), on incrémente
            $booking->event->decrement('available_seats', $ticketDifference);
        }
        
        return redirect()->route('user.bookings.index')
            ->with('success', 'Réservation mise à jour avec succès.');
    }
    
    /**
     * Annuler une réservation (marquer comme cancelled)
     */
    public function destroy(Registration $booking)
    {
        try {
            // Vérifier que la réservation appartient à l'utilisateur
            if ($booking->user_id !== Auth::id()) {
                if (request()->wantsJson()) {
                    return response()->json(['error' => 'Accès non autorisé.'], 403);
                }
                abort(403);
            }

            // Vérifier que la réservation est confirmée
            if ($booking->status !== 'confirmed') {
                if (request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Cette réservation est déjà annulée.'
                    ], 400);
                }
                return back()->with('error', 'Cette réservation est déjà annulée.');
            }

            // Marquer comme cancelled
            $booking->update(['status' => 'cancelled']);

            // Remettre les places disponibles
            if ($booking->event) {
                $booking->event->increment('available_seats', $booking->tickets_count);
            }

            // Répondre en JSON si c'est une requête AJAX
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Booking cancelled successfully.',
                    'booking_id' => $booking->id
                ]);
            }

            return redirect()->route('user.bookings.index')
                ->with('success', 'Réservation annulée avec succès.');

        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Erreur lors de l\'annulation: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Erreur lors de l\'annulation.');
        }
    }
    
    /**
     * Réactiver une réservation annulée (Book Again)
     */
    public function reactivate(Registration $booking)
    {
        try {
            // Vérifier que la réservation appartient à l'utilisateur
            if ($booking->user_id !== Auth::id()) {
                if (request()->wantsJson()) {
                    return response()->json(['error' => 'Accès non autorisé.'], 403);
                }
                abort(403);
            }

            // Vérifier que la réservation est annulée
            if ($booking->status !== 'cancelled') {
                if (request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Cette réservation n\'est pas annulée.'
                    ], 400);
                }
                return back()->with('error', 'Cette réservation est déjà confirmée.');
            }

            // Vérifier si l'événement existe encore
            if (!$booking->event) {
                if (request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Cet événement n\'existe plus.'
                    ], 404);
                }
                return back()->with('error', 'Cet événement n\'existe plus.');
            }

            // Vérifier si assez de places disponibles
            if ($booking->event->available_seats < $booking->tickets_count) {
                if (request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Pas assez de places disponibles.'
                    ], 400);
                }
                return back()->with('error', 'Pas assez de places disponibles pour réactiver cette réservation.');
            }

            // Réactiver la réservation (changer de cancelled à confirmed)
            $booking->update(['status' => 'confirmed']);

            // Décrémenter les places disponibles
            $booking->event->decrement('available_seats', $booking->tickets_count);

            // Répondre en JSON si c'est une requête AJAX
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Réservation réactivée avec succès.',
                    'booking_id' => $booking->id
                ]);
            }

            return redirect()->route('user.bookings.index', ['filter' => 'upcoming'])
                ->with('success', 'Réservation réactivée avec succès.');

        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Erreur lors de la réactivation: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Erreur lors de la réactivation.');
        }
    }
    
    /**
     * Télécharger le ticket
     */
    public function downloadTicket(Registration $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        
        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Cette réservation n\'est plus active.');
        }
        
        return view('user.bookings.ticket', compact('booking'));
    }
    
    /**
     * Exporter les réservations en CSV
     */
    public function export()
    {
        $bookings = Auth::user()->registrations()
            ->with('event.category')
            ->latest()
            ->get();
        
        $filename = 'mes-reservations-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            
            // En-têtes
            fputcsv($file, [
                'Référence',
                'Événement',
                'Date',
                'Lieu',
                'Statut',
                'Billets',
                'Prix unitaire',
                'Prix total',
                'Date réservation',
            ]);
            
            // Données
            foreach ($bookings as $booking) {
                $eventTitle = $booking->event ? $booking->event->title : 'Événement supprimé';
                $eventDate = $booking->event && $booking->event->start_date ? 
                    $booking->event->start_date->format('d/m/Y H:i') : 'Date non disponible';
                $eventPlace = $booking->event ? $booking->event->place : 'Lieu non défini';
                $unitPrice = $booking->event ? 
                    ($booking->event->is_free ? 'Gratuit' : '$' . number_format($booking->event->price, 2)) : 'N/A';
                $totalPrice = $booking->event ? 
                    ($booking->event->is_free ? 'Gratuit' : '$' . number_format($booking->event->price * $booking->tickets_count, 2)) : 'N/A';
                
                fputcsv($file, [
                    $booking->booking_reference ?? 'N/A',
                    $eventTitle,
                    $eventDate,
                    $eventPlace,
                    $booking->status === 'confirmed' ? 'Confirmé' : 'Annulé',
                    $booking->tickets_count,
                    $unitPrice,
                    $totalPrice,
                    $booking->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}