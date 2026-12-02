<?php

namespace Database\Factories;

use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Artist;

/**
 * @extends Factory<Album>
 */
class AlbumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'artist_id'    => Artist::factory(),
            'title'        => fake()->words(3, true),
            'release_year' => fake()->numberBetween(1990, 2025),
            'cover_image'  => 'https://picsum.photos/seed/' . fake()->unique()->numberBetween(1, 9999) . '/400',
        ];
    }
}
