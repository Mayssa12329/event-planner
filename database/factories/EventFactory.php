<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $categories = Category::pluck('id')->toArray();
        $users = User::pluck('id')->toArray();
        
        $startDate = $this->faker->dateTimeBetween('+1 week', '+2 months');
        $endDate = (clone $startDate)->modify('+'.rand(2, 8).' hours');
        
        $isFree = $this->faker->boolean(30);
        $price = $isFree ? 0 : $this->faker->randomFloat(2, 10, 500);
        
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(3, true),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'place' => $this->faker->address(),
            'price' => $price,
            'is_free' => $isFree,
            'category_id' => $this->faker->randomElement($categories),
            'capacity' => $this->faker->numberBetween(20, 1000),
            'available_seats' => function(array $attributes) {
                return $this->faker->numberBetween(0, $attributes['capacity']);
            },
            'image' => $this->faker->imageUrl(800, 600, 'events', true, 'event'),
            'created_by' => $this->faker->randomElement($users),
            'status' => 'active',
        ];
    }
}