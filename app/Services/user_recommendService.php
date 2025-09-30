<?php

namespace App\Services;
use App\Models\User_recommend;
use InvalidArgumentException;
use App\Models\Author;
use App\Models\User;
use App\Models\Categories;
use stdClass;

class user_recommendService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function recos_CA_array(User $user){
        $recos = self::recos($user)->get();
        $authorIds = $recos->pluck('author_id')->filter()->unique()->toArray();
        $categoryIds = $recos->pluck('category_id')->filter()->unique()->toArray();
        return [$authorIds , $categoryIds];
    }

    public static function recos(User $user){
        return User_recommend::where('user_id','=' ,$user->id);
    }
    public static function lowestreco(User $user){
        return self::recos($user)->orderBy('weight')->orderBy('updated_at')->first();
    }
    public static function deletereco(User_recommend $user_recommended){
        return $user_recommended->delete();
    }
    public static function update(User_recommend $user_recommended , float $value){
        $user_recommended->update([
            'weight' => $user_recommended->weight + $value
        ]);
    }
    public static function get_reco(User $user){
        return User_recommend::with('category','author')->where('user_id' ,'=',$user->id )->get();
    }

    public static function create(Categories|null $catego, Author|null $author, User $user, string $type){
        if (!in_array($type, ['author', 'category'])) {
            throw new InvalidArgumentException("Invalid type provided.");
        }

        // Validate based on the type.
        if ($type === 'author' && is_null($author)) {
            throw new InvalidArgumentException('An author must be provided for a book of type "author".');
        }

        if ($type === 'category' && is_null($catego)) {
            throw new InvalidArgumentException('A category must be provided for a book of type "category".');
        }
        $data = [
            'user_id'   => $user->id,
            'weight'    => 3,
            'type'      =>$type,
            'category_id' => $catego ? $catego->id : null,
            'author_id' => $author ? $author->id : null,
        ];

        return User_recommend::create($data);    
    }
}
