<?php

namespace Database\Factories;

use App\Models\Song;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Album;

/**
 * @extends Factory<Song>
 */
class SongFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'albuns_id'        => Album::factory(),
            'title'            => fake()->sentence(3),
            'is_explict'       => fake()->boolean(20),
            'duration_seconds' => fake()->numberBetween(120, 300),
            'track_number'     => fake()->numberBetween(1, 12),
            'audio_path'       => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-' . fake()->numberBetween(1, 16) . '.mp3',
        ];
    }
}
