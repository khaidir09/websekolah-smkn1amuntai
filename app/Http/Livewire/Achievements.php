<?php

namespace App\Http\Livewire;

use App\Models\Achievement;
use Livewire\Component;

class Achievements extends Component
{
    public $count = 9;
    public function render()
    {
        $achievements = Achievement::latest()->take($this->count)->get();
        $total_achievements = Achievement::count();
        return view('livewire.achievements',[
            'achievements' => $achievements,
            'total_achievements' => $total_achievements
        ]);
    }

    public function loadmore()
    {
        $this->count += 9;
    }
}
