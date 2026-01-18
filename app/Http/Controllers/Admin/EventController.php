<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    /**
     * Display a listing of the events.
     */
    public function index()
    {
        $events = Event::with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.events.create', compact('categories'));
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(Request $request)
    {
        // LOG: Afficher toutes les données reçues
        Log::info('Event Store Request Data:', $request->all());
        
        // Validation des données
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'category_id' => 'required|exists:MB_categories,id',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after:start_date',
                'place' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'capacity' => 'required|integer|min:1',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);
            
            Log::info('Validation passed:', $validated);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed:', $e->errors());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Validation failed. Please check your inputs.');
        }

        try {
            // Vérifier que l'utilisateur est connecté
            if (!auth()->check()) {
                Log::error('User not authenticated');
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'You must be logged in to create an event.');
            }
            
            Log::info('User ID:', ['user_id' => auth()->id()]);

            // Gérer l'upload de l'image
            $imagePath = null;
            if ($request->hasFile('image')) {
                Log::info('Image file detected');
                $imageName = 'event_' . Str::random(20) . '_' . time() . '.' . $request->file('image')->extension();
                $imagePath = $request->file('image')->storeAs('events', $imageName, 'public');
                Log::info('Image uploaded:', ['path' => $imagePath]);
            }

            // Préparer les données
            $eventData = [
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category_id' => $validated['category_id'],
                'created_by' => auth()->id(),
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'place' => $validated['place'],
                'price' => $validated['price'],
                'is_free' => $validated['price'] == 0,
                'capacity' => $validated['capacity'],
                'available_seats' => $validated['capacity'],
                'image' => $imagePath,
                'status' => 'active',
            ];
            
            Log::info('Event data prepared:', $eventData);

            // Créer l'événement
            $event = Event::create($eventData);
            
            Log::info('Event created successfully:', ['event_id' => $event->id]);

            return redirect()->route('admin.events.index')
                ->with('success', 'Event created successfully!');

        } catch (\Exception $e) {
            // Log l'erreur complète
            Log::error('Error creating event:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Supprimer l'image si elle a été uploadée
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
                Log::info('Image deleted after error');
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while creating the event: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $categories = Category::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:MB_categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'place' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            // Gérer l'upload de la nouvelle image
            if ($request->hasFile('image')) {
                // Supprimer l'ancienne image
                if ($event->image && Storage::disk('public')->exists($event->image)) {
                    Storage::disk('public')->delete($event->image);
                }

                $imageName = 'event_' . Str::random(20) . '_' . time() . '.' . $request->file('image')->extension();
                $validated['image'] = $request->file('image')->storeAs('events', $imageName, 'public');
            }

            // Mettre à jour is_free
            $validated['is_free'] = $validated['price'] == 0;

            // Mettre à jour l'événement
            $event->update($validated);

            return redirect()->route('admin.events.index')
                ->with('success', 'Event updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while updating the event: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        try {
            // Supprimer l'image associée
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }

            // Supprimer l'événement
            $event->delete();

            return redirect()->route('admin.events.index')
                ->with('success', 'Event deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'An error occurred while deleting the event: ' . $e->getMessage());
        }
    }

    /**
     * Archive the specified event.
     */
    public function archive(Event $event)
    {
        try {
            $event->update(['status' => 'archived']);

            return redirect()->route('admin.events.index')
                ->with('success', 'Event archived successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'An error occurred while archiving the event: ' . $e->getMessage());
        }
    }

    /**
     * Restore the specified event.
     */
    public function restore(Event $event)
    {
        try {
            $event->update(['status' => 'active']);

            return redirect()->route('admin.events.index')
                ->with('success', 'Event restored successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'An error occurred while restoring the event: ' . $e->getMessage());
        }
    }

}