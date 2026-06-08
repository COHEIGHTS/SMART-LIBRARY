<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 20);

        return [
            'book_id' => fake()->unique()->bothify('BK-####'),
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'category' => fake()->randomElement(['Fiction', 'Science', 'History', 'Technology', 'Art']),
            'quantity' => $quantity,
            'available' => $quantity,
            'description' => fake()->paragraph(),
        ];
    }

    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => [
            'available' => 0,
        ]);
    }
}
