<?php

namespace App\Jobs;
use App\Models\User;
use App\Models\Book;
use App\Models\User_recommended;
use App\Services\AuthorService;
use App\Services\CatgoriesService;
use App\Services\user_recommendService;
use Exception;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Queue\Queueable;
use Log;
use PHPUnit\Event\TestSuite\Sorted;

class recommendation implements ShouldQueue ,ShouldBeUniqueUntilProcessing
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $user ;
    public $book ;
    public $value;
    public function __construct(User $user,Book $book , float|null $value)
    {
        $this->user = $user;
        $this->book = $book;
        $this->value = $value;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $reco = user_recommendService::get_reco($this->user);
        $categories = $this->book->categories->pluck('id')->toArray();
        $author = $this->book->author->id;
        foreach($categories as $cat){

            if(self::is_less_than_limit($reco)){
                self::delete_lees_reco($this->user);
            }else{
                $re = $reco->where('category_id' , '=' , $cat)->first();

                if($re != null){
                    user_recommendService::update($re, $this->value ?? .1);
                }else{
                    user_recommendService::create(CatgoriesService::get_cat_by_id($cat),null,$this->user,'category');
                }    
            }
        }
        
        if(self::is_less_than_limit($reco)){
            self::delete_lees_reco($this->user);
        }else{
            $re = $reco->where('author_id','=',$author)->first();
            if($re != null){
                user_recommendService::update($re,$this->value ?? 1 );
            }else{
                user_recommendService::create(null,AuthorService::get_author_by_id($author),$this->user,'author');
            }    
        }
    }
    public function is_less_than_limit(Collection $reco ){
        return $reco->count() >= 50;
    }
    public function delete_lees_reco(User $user){
        try{
            $lowest = user_recommendService::lowestreco($user);
            user_recommendService::deletereco($lowest);
        }
        catch(Exception $e){
            Log::error('when to delte lowest reco  ' . $e->getMessage() . ' trace: ' . $e->getTraceAsString());
            throw $e;
        }
    }


}
