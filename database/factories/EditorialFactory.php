<?php

namespace Database\Factories;

use App\Models\Editorial;
use Illuminate\Database\Eloquent\Factories\Factory;

class EditorialFactory extends Factory
{
    protected $model = Editorial::class;

    public function definition(): array
    {
        return [
            'name'    => fake()->company(),
            'country' => fake()->country(),
        ];
    }
}