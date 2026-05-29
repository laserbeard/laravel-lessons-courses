<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::inRandomOrder()->first(),
            'number' => 1,
            'title' => ucfirst(fake()->words(mt_rand(2, 6), true)),
            'length' => fake()->numberBetween(Carbon::SECONDS_PER_MINUTE, 20 * Carbon::SECONDS_PER_MINUTE),
            'url' => 'https://www.youtube.com/watch?v=F3n8U6HW5CY&list=PL-FhWbGlJPfY8KK_1Tp6fdmCjlX8soQCA&index=48',
            'commit_url' => 'https://github.com/igorbabko/laravel-watch/commits/main/?before=54824b2c92d5b3ffd1cd3c29a36ad78fd5f4edc5+35'
            //
        ];
    }
}
