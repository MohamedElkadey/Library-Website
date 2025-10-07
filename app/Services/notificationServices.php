<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Book;
use App\Models\User;

class notificationServices
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }
    // user_id	message	type	is_read
    public static function add(User $user ,string $message , string $type = 'book_available'  ){
        return Notification::create([
            'user_id'   =>  $user->id,
            'message'   =>  $message,
            'type'      =>  $type,
            'is_read'   =>  false,
        ]);
    }    
    public static function read(Notification $notification){
        $notification->update(['is_read' => true]);
    }
}
