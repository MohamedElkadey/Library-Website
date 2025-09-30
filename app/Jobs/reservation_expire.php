<?php

namespace App\Jobs;

use App\Models\Reservation;
use App\Services\BlockService;
use App\Services\Reservation_penaltyService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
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
        if(!self::check_active()){
            return;
        }

        
    }

    public function add_to_resevation_penalty(){
        $last = Reservation_penaltyService::getforuser($this->user);
        $numberof_peatly = $last->count();
        if( $numberof_peatly <= 1){
            self::create_penatly();
        }
        else if(self::is_blocked() ){
            self::create_penatly();
            self::increase_block();
        }
        else if($last->nth(1,1  )->first()->created_at->addDays(3) >= now() ){
            self::create_penatly();
            $bl =BlockService::create($this->user  ,3);

            unblock::dispatch($bl)->delay($bl->end_at);
        }
        else{
            self::create_penatly();
        }
    }
    public function increase_block(){
        $bl = BlockService::get_block($this->user);
        BlockService::update_end($bl , $bl->end_at->addDays(3));
    }
    public function create_penatly(){
        Reservation_penaltyService::create($this->user , $this->reservation);
    }
    public function is_blocked(): bool{
        return BlockService::is_block($this->user);
    }
}
