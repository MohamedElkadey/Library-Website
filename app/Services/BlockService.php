<?php

namespace App\Services;

use App\Jobs\unblock;
use App\Models\Block;
use App\Models\Book;
use App\Models\User;

class BlockService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function get_block(User $user)
    {
        return Block::where('user_id', $user->id)->latest('end_at')->first();
    }

    public static function is_block(User $user)
    {
        $block = self::get_block($user);
        if (!$block) {
            return false;
        }
        return $block->blocked;
    }
    public static function create(User $user , int $end ,string $reson = "reservation too many times"){
        $block =  Block::create([
            'user_id'   => $user->id,
            'reason'    => $reson,
            'blocked'   => true,
            'start_at'  => now(),
            'end_at'    => now()->addDays($end)
        ]);
        unblock::dispatch($block)->delay(now()->addDays($end));
        return $block;
    }
    public static function update_end(Block $block , int $end){
        return $block->update(['end_at' => $end]);
    }
    public static function update_block(Block $block , bool $state){
        return $block->update(['blocked' => $state]);
    }

}
