<?php

namespace App\Services;
use App\Jobs\notifyUser;
use App\Models\User_interest;
use App\Models\Book;
use App\Models\User;

class user_interestService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }
    public static function interest_in_book(User $user , Book $book){
        
        return self::book_interest($user)->where('book_id','=',$book->id)->latest()->first();
    }
    public static function in_interest(User $user , Book $book){
        
        $in = self::interest_in_book($user ,  $book);
        if($in){
            if($in->cancel == false && $in->notified == false)
                return true;
        }
        return false;
    }
    public static function add(User $user , Book $book){
        $data = [
            'user_id'   => $user->id,
            'book_id'   => $book->id,
            'notified'  => false,
            'cancel'    => false,
        ];
        // check()
        return User_interest::create($data);
    }
    public static function still_active(Book $book){
        return User_interest::where('notified' ,'=' ,false)->where('cancel', '=',false)
        ->where('book_id' , '=', $book->id)->get();
    }
    public static function update(User_interest $user_interest, bool $cancel , bool $notified){
        return $user_interest->update([
            'notified'  => $notified,
            'cancel'    =>$cancel,
        ]);
    }
    public static function delete(User_interest $user_interest){
        return $user_interest->delete();
    }
    public static function book_interest(User $user){
        // check()
        return User_interest::where('user_id' , '=',$user->id);
    }
    public static function notify_user_inter(Book $book){
        $inters =  self::still_active($book);
        foreach($inters as $inter){
            notifyUser::dispatch($inter->user,"Book {$book->title} now Available" ,'book_available' , $inter);
        }

    }
    
}
