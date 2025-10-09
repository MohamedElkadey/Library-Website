<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\Cart_itemController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReservationController;
use App\Jobs\recommendation;
use App\Models\Cart_item;
use App\Models\Reservation_item;
use App\Services\BookService;
use App\Services\Cart_itemService;
use App\Services\CartService;
use App\Services\Reservaion_itemService;
use App\Services\ReservaionService;
use App\Services\user_recommendService;
use Database\Seeders\BookSeeder;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Services\AuthorService;
use Illuminate\Http\Request;
    


Route::get('/search',[BookController::class,'search_bar']);
Route::get('/author/{author}',[AuthorController::class , 'author_view']);
Route::get('search/category/{category}',[CategoriesController::class ,'book_of_category']);
Route::get('/categories',[CategoriesController::class,'index']);
Route::get('/books',[BookController::class,'getbooks']);


Route::get('/home', function (BookController $bookController) {
    $books = $bookController->index();
    if(Auth::user()){
        $reco = user_recommendService::get_reco(Auth::user());
        $catego = $reco->pluck('category_id')->filter()->unique()->toArray();
        // dd($catego);
        $authors = $reco->pluck('author_id')->filter()->unique()->toArray();
        $recommended = BookService::book_has_CA_array($authors,$catego,null)->paginate(20);
    }
    else{
        $recommended = null;
    }
    // dd($recommended);
    return view('home',compact('books','recommended'));
});
Route::get('/view/{book}',[BookController::class,'book_view']);
# ---------------------------------------------------------------------------------


# should be logout
Route::middleware('guest')->group(function(){
# regist
    Route::get('/register' , [RegisterController::class, 'show']);
    Route::post('/register' , [RegisterController::class, 'store']);
# login
    Route::get('/login' , [LoginController::class , 'show' ]);
    Route::post('/login' , [LoginController::class , 'getin' ]);
});
    
# should be login
Route::middleware('auth')->group(function(){
# logout
    Route::get('/logout',function(){
        Auth::logout();
        return redirect('/home');
    });
    #auth
    Route::post('/interest',[BookController::class , 'add_interest'])->name('interest');
    Route::post('/add-item',function(Request $request){
    //  check if cart open -> open      -> check if in cart of user -> return status false
    //                                                              -> false -> add cart
    //                     -> create new                            -> add cart

        $book = BookService::book_of_id($request['book_id']);
        $user = Auth::user();
        if(!$user || !$book){
                return response()->json(['status' => false]);
        }

        Log::info($user->id . ' try to add a book ' . $book->id);

        $cart = CartService::getopencart($user);
        
        if($cart == null){
            $cart = CartService::createCart($user);
        }else{
            Log::info("wellcome to hell");
            $canadd = Cart_itemService::canadd($user,$book );
            if($canadd['status'] == false){
                Log::info($canadd['massage'] . ' '. $canadd['status']);
                if($canadd['massage'] == 'in your cart'){
                    Cart_itemService::delete(Cart_itemService::getbyCart($cart)->where('book_id' ,'=' , $book->id)->first());
                    return response()->json(['status' =>false ,'massage'=>'book removed']);
                }else{
                    return response()->json(['status' =>false , 'massage' => $canadd['massage']]);
                }

            }

        }
        $data = $request->validate([
                'due_at' => [
                'required',
                'date',
                'after:today',
                'before_or_equal:' . now()->addDays(14)->toDateString(),
            ],
        ]);
        recommendation::dispatch($user , $book,2);

        if(Cart_itemService::add_item($cart,$book,$data)){
            return response()->json(['status' => true,'massage' => 'book added successfully']);
        }
            return response()->json(['status' => false,'massage' => 'book added failed']);


    })->name('toggle.cart');
    Route::get('/reservation',[ReservationController::class,'get_reservations_of_user']);
    Route::get('/reservation/items/{reservation}',[ReservationController::class,'geitems_in_reservaion']);
    # ---------------------------------------------------------------------------------
    Route::post('/reservation/{cart}', [ReservationController::class,'start_reservation']);
    Route::get('/cart' , function(){
        
        $cart = CartService::getopencart(Auth::user());
        if($cart != null){
            $items = Cart_itemService::getbyCart($cart);
        }
        else{
            $items = null;
        }
        return view('cart_view' ,compact('cart','items'));
    });
    Route::delete('/cart/{cart_item}',[Cart_itemController::class,'delete']);
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});


Route::middleware('role:librarian')->group(function(){
    # *************************************************************************************************
        #control books
            Route::get('/control-books', function (BookController $BookController) {
                $books = $BookController->index();
                return view('role.book_control',compact('books'));
            });
            Route::get('/control-books', function (BookController $BookController , Request $request) {
                $books = $BookController->search($request);
                return view('role.book_control',compact('books'));
            });
            Route::delete('/control-books/{book}', [BookController::class, 'destroy']);
        # ---------------------------------------------------
        # update book
            Route::get('/update-book/{book}', [BookController::class, 'edit']);
            Route::post('/update-book/{book}', [BookController::class, 'update']);
        # ---------------------------------------------------
        # add book -> get , post 
            Route::get('/add-book', function (AuthorController $AuthorCollection , CategoriesController $Cat) {
                $authors = $AuthorCollection->getall();
                $categories = $Cat->getall();
                return view('role.add_book',compact('authors','categories'));
            });
            Route::post('/add-book',[BookController::class,'store']);
        # *************************************************************************************************
        #control books
            Route::get('/control-authors', function (AuthorController $AuthorController) {
                $authors = $AuthorController->index();
                return view('role.author_control',compact('authors'));
            });
            Route::get('/control-authors', function (AuthorController $AuthorController , Request $request) {
                $authors = $AuthorController->search($request);
                return view('role.author_control',compact('authors'));
            });
            Route::delete('/control-authors/{author}', [AuthorController::class, 'destroy']);
        # ---------------------------------------------------
            # update author
            Route::get('/update-author/{author}', [AuthorController::class, 'edit']);
            Route::post('/update-author/{author}', [AuthorController::class, 'update']);
        # ---------------------------------------------------
            # add author -> get , post
            Route::get('/add-author', function () {
                return view('role.add_author');
            });
            Route::post('/add-author',[AuthorController::class,'store']);
        # *************************************************************************************************
        #control categorys
            
            Route::get('/control-category', function (CategoriesController $CategoriesController , Request $request) {
                $categories = $CategoriesController->search($request);
                return view('role.catego_control',compact('categories'));
            });
            Route::delete('/control-category/{category}', [CategoriesController::class, 'destroy']);
        # ---------------------------------------------------
            # update category
            Route::get('/update-category/{category}', [CategoriesController::class, 'edit']);
            Route::post('/update-category/{category}', [CategoriesController::class, 'update']);
        # ---------------------------------------------------
            # add category -> get , post
            Route::get('/add-category', function () {
                return view('role.add_categ');
            });
            Route::post('/add-category',[CategoriesController::class,'store']);
        # *************************************************************************************************
            Route::post('borrow/return/{id}',[BorrowController::class,'return_book']);
            Route::post('/borrow/return',[BorrowController::class,'get_borrowed_books']);
            Route::get('/borrow/return',function(){
                return view('librarian.start_return');
            });
            Route::get('/borrow', function(){
                return view('librarian.start_borrow');
            });
            Route::delete('/borrow/{item}',function(Reservation_item $item){
                $items =  Reservaion_itemService::getByReservation($item->reservation);
                if($items != null && $items->count() <= 1){
                    ReservaionService::updatestatus($item->reservation , 'cancelled');
                    return back()->with(['success' => 'item delted']);
                }
                Reservaion_itemService::delete($item); 

                return back()->with(['success' => 'item delted']);
            });
            Route::put('/borrow/{reservation}' , [BorrowController::class,'borrow']);
            Route::post('/borrow', [BorrowController::class, 'start_borrow_by_code']);

});





