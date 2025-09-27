<?php

namespace Database\Factories;

use Faker\Calculator\Isbn;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $covers = ['img1.jpg', 'img2.jpg', 'img3.jpg'];
        $total = $this->faker->numberBetween(1,100);
        return [
            'title' => $this->faker->sentence(3),
            'author_id' => \App\Models\Author::inRandomOrder()->first()->id,
            'published_year' => $this->faker->numberBetween(1000,now()->year),
            'isbn'  =>$this->faker->iban(),
            'total_copies' => $total,
            'price'     =>$this->faker->numberBetween(1000,int2: 1500),
            'available_copies' => $this->faker->numberBetween(1,$total),
            'description' => $this->faker->paragraph(rand(1,4)),
            'cover_url' => 'books/'.$covers[array_rand($covers)],
        ];
    }
}
