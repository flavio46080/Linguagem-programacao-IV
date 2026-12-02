<?php

namespace Database\Factories;

use App\Models\Artist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Artist>
 */
class ArtistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'            => fake()->name(),
        'genre'           => fake()->randomElement(['Rock', 'Pop', 'Funk', 'Trap', 'Samba', 'Sertanejo']),
        'profile_pic_url' => 'https://picsum.photos/seed/' . fake()->unique()->numberBetween(1, 9999) . '/300',
        ];
    }
}
