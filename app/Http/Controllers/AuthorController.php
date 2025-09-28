<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Services\AuthorService;
use Auth;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function getall(){
        return Author::all()->sortBy('name');
    }
    public function author_view(Author $author){
        $books = Book::select('title','cover_url')->whereHas('author', function ($q) use($author){
            $q->where('author_id' , '=',$author->id);
        })->paginate(20);
        return view('author',compact('author','books'));
    }
    public function index(){
        return Author::orderBy('name')->paginate(20);
    }
    public function search(Request $request){
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'bio'  => 'nullable|string',
            'by' => 'nullable|in:name,create,update',
            'sort'   => 'nullable|in:asc,desc',
        ]);
        $authors = Author::query();
        if(!empty($data['name'])){
            $authors = $authors->where('name','like','%' . $data['name'] . '%');
        }
        if(!empty($data['bio'])){
            $authors = $authors->where('bio','like','%' . $data['bio'] . '%');
        }
        if(!empty($data['sort']) && !empty($data['by'])){
            $sortField = match ($data['by']) {
                'name'   => 'name',
                'create' => 'created_at',
                'update' => 'updated_at',
                default  => 'name',
            };
            $authors = $authors->orderBy($sortField, $data['sort']);

        }else if (!empty($data['sort']) && empty($data['by'])){
            $authors = $authors->orderBy('name', $data['sort']);
        }
        else{
            $authors = $authors->orderBy('name','asc');
        }

        return $authors->orderBy('name')->paginate(20);
    }
    public function edit(Author $author){
        return view('role.edit_author', compact('author'));
    }

    public function store(Request $request){
        $data = $request->validate([
            'name' =>   'required|string|max:255|unique:authors,name',
            'bio'  =>   'nullable|string'
        ]);
        $data['created_at'] = now();
        $data['updated_at'] = now();
        Author::create($data);
        
        return redirect('/control-authors')->with('success','Author created');
    }
    public function update(Request $request , Author $author){
        $data = $request->validate([
            'name' =>   'required|string|max:255|unique:authors,name,' . $author->id,
            'bio'  =>   'nullable|string',
        ]);
        $author->update($data);
        return redirect('/control-authors')->with('success', 'Author updated');
    }
    public function destroy(Author $author){
        if($author->delete())
            return back()->with('success','Author Deleted');
        else
            return back()->with('error','Failed to delete author');

    }
}
