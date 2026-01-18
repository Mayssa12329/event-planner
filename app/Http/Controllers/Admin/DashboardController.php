<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\Category;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord administrateur
     */
    public function index()
    {
        // Statistiques générales
        $totalEvents = Event::count();
        $totalUsers = User::count();
        $totalRegistrations = Registration::count();
        $totalRevenue = Registration::whereNotNull('price')->sum('price');

        // Événements récents
        $recentEvents = Event::with('category')
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Tous les événements (paginés pour la vue)
        $events = Event::with('category')
            ->latest('created_at')
            ->paginate(10);

        // Utilisateurs récents
        $recentUsers = User::latest('created_at')
            ->limit(5)
            ->get();

        // Événements les plus populaires
        $topEvents = Event::withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->limit(5)
            ->get();

        // Inscriptions récentes
        $recentRegistrations = Registration::with(['user', 'event'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Catégories
        $categories = Category::all();

        return view('admin.dashboard', compact(
            'totalEvents',
            'totalUsers',
            'totalRegistrations',
            'totalRevenue',
            'recentEvents',
            'events',
            'recentUsers',
            'topEvents',
            'recentRegistrations',
            'categories'
        ));
    }
}
