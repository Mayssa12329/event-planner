<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Exécuter les seeders dans l'ordre
        $this->call([
            CategorySeeder::class,
            AdminSeeder::class,
            EventSeeder::class,
        ]);
        
        $this->command->info('🎉 Database seeding completed!');
        $this->command->info('Admin: admin@eventplanner.com / password123');
        $this->command->info('User: user@eventplanner.com / password123');
    }
}