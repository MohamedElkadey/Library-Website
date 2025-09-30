<?php

namespace App\Jobs;
use App\Models\Block;
use App\Services\BlockService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class unblock implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $block;
    public function __construct(Block $block)
    {
        $this->block = $block;
    }

    /**
     * Execute the job.
     */
    public function check_if_updated(){
        if($this->block->end_at > now())
            return true;
        return false;
    }
    public function handle(): void
    {
        if(self::check_if_updated())
            return;
        BlockService::update_block($this->block , false);
    }
}
