<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Registration extends Model
{
    protected $table = 'MB_registrations';
    
    protected $fillable = [
        'user_id',
        'event_id',
        'status',
        'booking_reference',
        'tickets_count',
        'special_requests',
        'cancellation_reason',
    ];
    
    protected $attributes = [
        'status' => 'confirmed',
        'tickets_count' => 1,
    ];
    
    protected function casts(): array
    {
        return [
            'tickets_count' => 'integer',
        ];
    }
    
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($registration) {
            if (empty($registration->booking_reference)) {
                $registration->booking_reference = 'BK-' . strtoupper(Str::random(10));
            }
        });
    }
    
    // Relations
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'confirmed');
    }
    
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
    
    public function scopeUpcoming($query)
    {
        return $query->whereHas('event', function($q) {
            $q->where('start_date', '>=', now());
        });
    }
    
    public function scopePast($query)
    {
        return $query->whereHas('event', function($q) {
            $q->where('start_date', '<', now());
        });
    }
    
    // Méthodes
    public function getTotalPriceAttribute()
    {
        if (!$this->event) return 0;
        return $this->event->price * $this->tickets_count;
    }
    
    public function canBeCancelled()
    {
        if ($this->status !== 'confirmed') return false;
        if (!$this->event) return false;
        return $this->event->start_date->diffInHours(now()) >= 24;
    }
    
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ]);
        
        if ($this->event) {
            $this->event->increment('available_seats');
        }
        
        return $this;
    }
}