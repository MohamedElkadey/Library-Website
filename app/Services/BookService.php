<?php

namespace App\Services;

use App\Models\Book;
use Ramsey\Uuid\Type\Integer;
class BookService
{
    /**
     * Create a new class instance.
     */

    public static function book_has_CA_array(array $author_ids , array $category_ids ,Book|null $without){
        // {{dd($category_ids);}}
        $books = Book::with('categories')
            ->where(function ($query) use ($category_ids, $author_ids) {
                $query->whereHas('categories', function ($q) use ($category_ids) {
                    $q->whereIn('categories.id', $category_ids);
                })
                ->orWhereHas('author', function ($q) use ($author_ids) {
                    $q->whereIn('author_id', $author_ids);
                });
            });
            if($without){
               $books = $books->where('id', '!=' , $without->id);
            }
            $books = $books->inRandomOrder();
        return $books;
    }
    public static function bookView(Book $book){
        return Book::where('id', operator: $book->id)
        ->select('id','title','published_year','cover_url','description','author_id','available_copies')
        ->with(['categories:id,name', 'author:id,name,bio'])
        ->first();
    }
    public static function increase_decrease_book(Book $book , bool $increase){
        if($increase){
            $book->increment('available_copies');
        }
        else{
            $book->decrement('available_copies');
        }
        $book->save();
    }
    public static function search(array $filters = [],int $number = 20)
    {
        $query = Book::query();

        if (!empty($filters['title'])) {
            $query->where('title', 'like', '%' . $filters['title'] . '%');
        }

        if (!empty($filters['author'])) {
            $query->whereHas('author', function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['author'] . '%');
            });
        }

        if (!empty($filters['category'])) {
            $query->whereHas('categories', function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['category'] . '%');
            });
        }

        if (!empty($filters['year'])) {
            $query->where('published_year', $filters['year']);
        }

        if (!empty($filters['by']) && !empty($filters['sort'])) {
            if ($filters['by'] === 'author') {
                $query->join('authors', 'books.author_id', '=', 'authors.id')
                    ->orderBy('authors.name', $filters['sort'])
                    ->select('books.*'); // avoid column conflicts
            } else {
                $sortField = match ($filters['by']) {
                    'title'     => 'title',
                    'year'      => 'published_year',
                    'total'     => 'total_copies',
                    'available' => 'available_copies',
                    'update'    => 'updated_at',
                    default     => 'title',
                };
                $query->orderBy($sortField, $filters['sort']);
            }
        } else {
            $query->orderBy('title', 'asc');
        }

        return $query->with(['author','categories'])->paginate($number);

    }
    public static function book_of_id($book){
        return Book::where('id' , '=',$book)->first();
    }
}
