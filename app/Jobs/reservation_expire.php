<?php

namespace App\Jobs;

use App\Models\Reservation;
use App\Services\BookService;
use App\Services\Reservaion_itemService;
use App\Services\BlockService;
use App\Services\ReservaionService;
use App\Services\Reservation_penaltyService;
use App\Services\user_interestService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use PhpParser\Node\Stmt\Block;

class reservation_expire implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $reservation;
    public $user;
    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
        $this->user = $this->reservation->user;
       
    }
    public function check_active(){
        $status = $this->reservation->status;
        if($status == 'active'){
            return true;
        } 
        return false;
    }
    
    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Job started for reservation ID: {$this->reservation->id}");
        if(!self::check_active()){
            Log::info("Reservation {$this->reservation->id} is not active, job stopped.");
            return;
        }
        $ch = ReservaionService::isexpire($this->reservation);
        Log::info("Reservation {$this->reservation->id} expired status: " . ($ch ? 'true' : 'false'));

        if ($ch) {
            $this->add_to_resevation_penalty();
            $this->return_books();
            Log::info("Reservation {$this->reservation->id} expired actions completed.");
        } else {
            Log::info("Reservation {$this->reservation->id} not expired, rescheduling job.");
            self::dispatch($this->reservation)
                ->delay($this->reservation->expire_at);
        }
        
    }
    public function return_books(){
        Log::info("Returning books for reservation ID: {$this->reservation->id}");
        $items = Reservaion_itemService::getByReservation($this->reservation);
        foreach ($items as $item) {
            $inters =  user_interestService::still_active($item->cart_item->book);
            BookService::increase_decrease_book($item->cart_item->book, true);
            foreach($inters as $inter){
                notifyUser::dispatch($inter->user,"Book {$item->cart_item->book->title} now Available" ,'book_available' , $inter);
            }
        }
    }

     public function add_to_resevation_penalty()
    {
        Log::info("Adding penalty for user ID: {$this->user->id}");
        $last = Reservation_penaltyService::getforuser($this->user);
        $count = $last->count();
        Log::info("User {$this->user->id} has {$count} previous penalties");

        if ($count <= 1) {
            $this->create_penatly();
        } elseif ($this->is_blocked()) {
            $this->create_penatly();
            $this->increase_block();
            Log::info("User {$this->user->id} already blocked, increased block duration.");
        } elseif ($last->nth(1, 1)->first()->created_at->addDays(3) >= now()) {
            $this->create_penatly();
            $bl = BlockService::create($this->user, 3);
            Log::info("User {$this->user->id} blocked for 3 days.");
            unblock::dispatch($bl)->delay($bl->end_at);
        } else {
            $this->create_penatly();
        }
    }
    
    public function increase_block(){
        $bl = BlockService::get_block($this->user);
        BlockService::update_end($bl , $bl->end_at->addDays(3)->timestamp);
    }
    public function create_penatly(){
        Reservation_penaltyService::create($this->user , $this->reservation);
        Log::info("Penalty created for user {$this->user->id}");
    }
    public function is_blocked(): bool{
        return BlockService::is_block($this->user);
    }
}
