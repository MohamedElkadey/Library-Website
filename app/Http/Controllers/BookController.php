<?php

namespace App\Http\Controllers;

use App\Jobs\recommendation;
use App\Models\Author;
use App\Models\User;
use App\Models\Categories;
use App\Models\User_interest;
use App\Services\AuthorService;
use App\Services\CatgoriesService;
use App\Services\BookService;
use App\Models\Book;
use App\Services\Cart_itemService;
use App\Services\user_interestService;
use App\Services\user_recommendService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    // |regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{2,40}$/
    public function search_bar(Request $request){
        $data = $request->validate([
            'search' => 'required|string|max:255',
            // 'sort'     => 'nullable|in:asc,desc',
            // 'by'       => 'nullable|in:title,year',
// , 'sort'=>$data['sort'],'by'=>$data['by']
        ]) ;
        $books = BookService::search(['title' => $data['search'] ]);
        $authors = AuthorService::search(['name'=>$data['search']]);
        $categories = CatgoriesService::search(['name'=>$data['search']]);

        return view('search',compact('books','authors','categories'));

    }
    public function search(Request $request ,$number =20){
        $validated =  $request->validate([
            'title'    => 'nullable|string|max:255',
            'author'   => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'year'     => 'nullable|integer|min:1000|max:' . date('Y'),
            'sort'     => 'nullable|in:asc,desc',
            'by'       => 'nullable|in:title,author,year,total,available,update',
        ]);
        return BookService::search($validated,$number);
    }
    public function getbooks(Request $request){
        $data = $request->validate([
            'by'    => 'nullable|string|in:title,year',
            'sort'  => 'nullable|string|in:asc,desc'
        ]);
        if(empty( $data)){
            $books = Book::select('id','title','cover_url','author_id')->latest()->paginate(25);
        }
        else{
            $books =  self::search($request, 25); // this return paginated books LengthAwarePaginator
            $books->getCollection()->transform(function ($book) {
                return (object)[
                    'id'         => $book->id,
                    'title'      => $book->title,
                    'cover_url'  => $book->cover_url,
                    'author_id'  => $book->author_id,
                ];
            });
            
        }
        return view('books_page',compact('books'));

    }

        public function index(){
            $books = Book::select('id','title','cover_url','author_id')
    // ->with(['categories:id,name', 'author:id,name'])
                 ->latest()
                 ->paginate(20);
            return $books;
        }
        public function book_view(Book $book ){
            # book
            $book = BookService::bookView($book);
            #array of categories and author of the book
            $categ_array = $book->categories->pluck('id')->toArray(); 
            $authors = $book->author->toarray();
            # get books like this book
            $like_this = BookService::book_has_CA_array($authors,$categ_array,$book);
            $like_this = $like_this->paginate(20);
            $user =  Auth::user();
            # check if the user want this book to notify 
            $due_date = null;

            if($user && $book->available_copies >= 1){
                $in_interest = user_interestService::in_interest($user,$book);
                $incart = Cart_itemService::incart($user,$book) ;
                if($incart != null){
                    $due_date = $incart->due_at;
                    if(!(now()->between($incart->updated_at , $due_date ))){
                        Cart_itemService::delete($incart);
                        $incart = false;
                        $due_date = null;
                    }
                    else{
                        $incart = true;
                    }
                }
                recommendation::dispatch($user,$book,null);
            }
            else{
                $in_interest = false;
                $incart = false;
            }
            return view('book_view',compact('book','like_this' , 'in_interest','incart','due_date'));
        }
        public function add_interest(Request $request){
            $data = $request->validate([
                'book_id' => 'required|exists:books,id'
            ]);
            
            if(!Auth::id())
                return ['status' =>false ,'massage' => 'you must be login'];
            
            $user = Auth::user();
            $book =  BookService::book_of_id($data['book_id']);
            if(!$book || !$user)
                return response()->json(['status' => false, 'massage'=>'invalid email or book']);

            $inte = user_interestService::interest_in_book($user,$book) ; 
           
            if($inte){
                if($inte->cancel == true){
                    user_interestService::update($inte,false,false);
                    return response()->json(['status' => true , 'massage'=>'canceled']);
                }
                else{
                    user_interestService::update($inte,true,false);
                    return response()->json(['status' => false,'massage'=>'something wrong']);
                }
            }
            user_interestService::add($user , $book);
                return response()->json(['status' => true,'massage'=>'you will get massage when the book be avilable']);
            
        }
        public function store(Request $request){
            $data = $request->validate([
                'author_id'        => 'required|exists:authors,id',
                'title'            => 'required|string|max:255',
                'isbn'             => 'nullable|string|max:20|unique:books,isbn',
                'description'      => 'nullable|string',
                'published_year'   => 'nullable|integer|min:1000|max:' . date('Y'),
                'total_copies'     => 'required|integer|min:1',
                'available_copies' => 'required|integer|min:0|lte:total_copies',
                'price'            => 'required}float|min:10',
                'categories_id'   => 'array',
                'categories_id.*' => 'exists:categories,id',
                'cover_url'        => 'nullable|url',
            ]);
            
            $book = Book::create([
                'author_id'        => $data['author_id'],
                'title'            => $data['title'],
                'description'      => $data['description'] ?? null,
                'published_year'   => $data['published_year'] ?? null,
                'total_copies'     => $data['total_copies'],
                'price'            => $data['price'],
                'available_copies' => $data['available_copies'],
                'cover_url'        => $data['cover_url'] ?? null,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
            
            $book->categories()->sync($data['categories_id'] ?? []);
            return redirect(url('/control-books'))->with('success', 'Book added');
        }
   
    public function edit(Book $book){
        $book->load(['author', 'categories']);
        $authors = Author::all();
        $categories = Categories::all();

        return view('role.edit_book', compact('book', 'authors', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'author_id'        => 'required|exists:authors,id',
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'published_year'   => 'nullable|integer|min:1000|max:' . date('Y'),
            'total_copies'     => 'required|integer|min:1',
            'available_copies' => 'required|integer|min:0|lte:total_copies',
            'category_ids'     => 'array',
            'category_ids.*'   => 'exists:categories,id',
            'cover_url'        => 'nullable|url',
        ]);

        $book->update($data);
        $book->categories()->sync($data['category_ids'] ?? []);
        if($data['available_copies'] >  0){
            user_interestService::notify_user_inter($book);
        }

        return redirect(url('/control-books'))->with('success', 'Book updated');

    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success', 'Book deleted');
    }
}


