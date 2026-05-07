<?php

namespace Database\Factories;

use App\Models\Author;      // ← Agregar esto
use App\Models\Editorial;   // ← Agregar esto
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title'         => fake()->sentence(3),
            'description' => fake()->sentence(3),
            'authors_id'    => Author::inRandomOrder()->first()->id,
            'editorials_id' => Editorial::inRandomOrder()->first()->id,
        ];
    }
}