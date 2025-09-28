<?php

namespace App\Jobs;
use App\Models\User;
use App\Models\Book;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class recommendation implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $user ;
    private $book ;
    public function __construct(User $u,Book $b)
    {
        $user = $u;
        $book = $b;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $book = 1 ;
    }
}
