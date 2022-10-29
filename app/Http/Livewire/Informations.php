<?php

namespace App\Http\Livewire;

use App\Models\Information;
use Livewire\Component;

class Informations extends Component
{
    public $count = 8;
    public function render()
    {
        $informations = Information::latest()->take($this->count)->get();
        $total_informations = Information::count();
        return view('livewire.informations',[
            'informations' => $informations,
            'total_informations' => $total_informations
        ]);
    }

    public function loadmore()
    {
        $this->count += 8;
    }
}
