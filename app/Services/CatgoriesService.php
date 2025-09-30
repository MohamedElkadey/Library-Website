<?php

namespace App\Services;
use App\Models\Categories;
use Brick\Math\BigInteger;
use stdClass;
class CatgoriesService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function search(array $data = []){
        $query = Categories::query();
        if(!empty($data['name'])){
            $query->where('name','like','%'.$data['name'].'%');
        }
        if(!empty($data['sort']) && !empty($data['by'])){
            $sortField = match ($data['by']) {
                'name'   => 'name',
                'create' => 'created_at',
                'update' => 'updated_at',
                default  => 'name',
            };
            $query->orderBy($sortField, $data['sort']);
        }else if(!empty($data['sort']) && empty($data['by'])){
            $query->orderBy('name', $data['sort']);
        }
        else{
            $query->orderBy('name','asc');
        }
        return $query->orderBy('name')->paginate(30);
    }
    public static function get_cat_by_id( int $categories){
        return Categories::where('id' , '=' , $categories)->first();
    }
}
