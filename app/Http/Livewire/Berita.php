<?php

namespace App\Http\Livewire;

use App\Models\News;
use Livewire\Component;

class Berita extends Component
{
    public $count = 6;
    public function render()
    {
        $news = News::latest()->take($this->count)->get();
        $total_news = News::count();
        return view('livewire.news',[
            'news' => $news,
            'total_news' => $total_news
        ]);
    }

    public function loadmore()
    {
        $this->count += 6;
    }
}
