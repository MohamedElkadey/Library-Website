<?php

namespace App\Services;
use App\Models\Author;
class AuthorService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function search(array $filters = [])
    {
        $query = Author::query();

        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        return $query->paginate(30);
    }
    public static function get_author_by_id($author){
        return Author::where('id' , '=', $author)->first();
    }
}
