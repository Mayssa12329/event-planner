<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Event;

$event = Event::where('title', 'City Marathon Run')->first();
if ($event) {
    $event->image = 'https://images.unsplash.com/photo-1552674605-5defe6aa44bb?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80';
    $event->save();
    echo "✅ Image updated for City Marathon Run event!\n";
} else {
    echo "❌ City Marathon Run event not found!\n";
}
