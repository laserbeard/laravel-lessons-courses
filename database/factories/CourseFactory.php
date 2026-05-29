<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->words(rand(2, 6), true)),
            'description' => fake()->paragraph(2),
            'repository_url' => 'https://github.com/igorbabko/laravel-watch/commit/ea3b9e94074ce3b9086fa03267d61f1e320d7090#diff-0c3dd0f2a42325d28cfafead1717a3808705415aedd79306d15a30a36d0f144c'
        ];
    }
}
