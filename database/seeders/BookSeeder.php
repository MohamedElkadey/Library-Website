<?php

namespace Database\Seeders;

use App\Models\Categories;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::factory(70)->create()->each(function($book){
            $categories = Categories::inRandomOrder()->take(rand(1,3))->pluck('id');
            $book->categories()->attach($categories);
        });
        
    }
}
