<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Récupérer tous les événements avec pagination
        $events = Event::with('category')
            ->orderBy('start_date', 'asc')
            ->paginate(12);
        
        // Récupérer toutes les catégories
        $categories = Category::all();
        
        // Retourner la vue avec les données
        return view('admin.dashboard', compact('events', 'categories'));
    }
}