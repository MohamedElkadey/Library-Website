<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use App\Models\User_interest;
use App\Services\notificationServices;
use App\Services\user_interestService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Log;
use Illuminate\Support\Str;
class notifyUser implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $user;
    public $message;
    public $type;
    public $user_interest;
    public function __construct(User $user , string $message , string $type , User_interest|null $user_interest )
    {
        $this->user = $user;
        $this->message = Str::limit($message , 255);
        $this->type = $type;
        $this->user_interest = $user_interest;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if( notificationServices::add($this->user,$this->message ,$this->type)){
            Log::info('create notification ');
            if($this->type == 'book_available'){
                user_interestService::update($this->user_interest , false ,true);
            }
        }
        else{
            notifyUser::dispatch($this->user,$this->message ,$this->type)->delay(now()->addMinutes(5));
        }
        
    }
}
