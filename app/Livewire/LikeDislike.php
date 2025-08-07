<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tweet;
use App\Models\Like;

class LikeDislike extends Component
{
    public $tweet;
    public $likes;
    public $dislikes;
    public $userReaction;

    public function mount(Tweet $tweet)
    {
        $this->tweet = $tweet;
        $this->refreshCounts();
    }

public function react($type)
{
    $existing = Like::where('user_id', auth()->id())
        ->where('tweet_id', $this->tweet->id)
        ->first();

    if ($existing && $existing->is_like === $type) {
        $existing->delete();
    } else {
        Like::updateOrCreate(
            ['user_id' => auth()->id(), 'tweet_id' => $this->tweet->id],
            ['is_like' => $type]
        );
    }

    // Reload tweet relation so counts are fresh
    $this->tweet->refresh();

    $this->refreshCounts();
}


private function refreshCounts()
{
    $this->likes = $this->tweet->likes()->where('is_like', true)->count();
    $this->dislikes = $this->tweet->likes()->where('is_like', false)->count();

    // Fresh fetch the user's reaction again from DB to update $userReaction
    $this->userReaction = Like::where('user_id', auth()->id())
        ->where('tweet_id', $this->tweet->id)
        ->value('is_like');
}

    public function render()
    {
        return view('livewire.like-dislike');
    }
}
