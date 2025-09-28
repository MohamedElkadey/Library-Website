<?php 

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Book;
use Illuminate\Http\Request;
use App\Services\CatgoriesService;

use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    public function getall(){
        return Categories::all()->sortBy('name');
    }
    public function index(Request $request){
        $request->validate([
            'sort'  =>  'nullable|in:asc,desc'
        ]);
        $categories = self::search($request);
        return view('categories',compact('categories'));
    }
    public function search(Request $request){
        $data = $request->validate([
            'name' =>   'nullable|string|max:120',
            'by' => 'nullable|in:name,create,update',
            'sort'   => 'nullable|in:asc,desc',
        ]);
        return CatgoriesService::search($data);
    }
    public function book_of_category(Categories $category){
        $books = Book::query()->select('id','author_id','title','cover_url');
        $books->whereHas('categories',function ($q) use($category) {
            $q->where('categories.id' ,'=' , $category->id);
        });
        $books =  $books->orderBy('title')->with('categories:name')->paginate(20);
        $authors = null;
        $categories = null;
        return view('search',compact('books','authors' , 'categories'));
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
