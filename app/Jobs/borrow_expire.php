<?php

namespace App\Jobs;

use App\Models\Borrow;
use App\Models\Reservation_item;
use App\Services\FineService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class borrow_expire implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $borrow;
    public $user;
    public function __construct(Borrow $borrow)
    {
        $this->borrow = $borrow;
        $this->user   = $this->borrow->reservation_item->user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if($this->borrow->status != 'borrowed')
            return;
        $end = Carbon::parse($this->borrow->due_at)->endOfDay();
        if($end->isFuture()){
            borrow_expire::dispatch($this->borrow)->delay($this->borrow->due_at);
            return;
        }

        $this->borrow->update(['status' => 'late']);
        notifyUser::dispatch($this->user , 'You have missed your {$this->borrow->cart_item->book->title} Book return deadline.' , 'due_soon', null);
        FineService::create_fine($this->borrow , 'You have missed your {$this->borrow->cart_item->book->title} Book return deadline.',.2);
    }
}
