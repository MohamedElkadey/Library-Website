<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    public function getall(){
        return Categories::all()->sortBy('name');
    }
    public function index(){
        return Categories::orderBy('name')->paginate(20);
    }
    public function search(Request $request){
        $data = $request->validate([
            'name' =>   'nullable|string|max:120',
            'by' => 'nullable|in:name,create,update',
            'sort'   => 'nullable|in:asc,desc',
        ]);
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
        return $query->orderBy('name')->paginate(20);
    }
    public function store(Request $request){
        $data = $request->validate([
            'name' =>   'required|string|max:120|unique:categories,name',
        ]);
        if( Categories::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            ]))
        return redirect('/control-category')->with('success', 'Category created');
        

    }
    public function edit(Categories $category){
        return view('role.edit_catego', compact('category'));
    }
    public function update(Request $request, Categories $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120|unique:categories,name,' . $category->id,
        ]);

        $category->update($data);
        return redirect('/control-category')->with('success', 'Category updated');
            
    }

    public function destroy(Categories $category)
    {
        if($category->delete())
            return back()->with('success', 'Category deleted');
        else
            return back()->with('erorr', 'Failed to delete Category');
    }


}
