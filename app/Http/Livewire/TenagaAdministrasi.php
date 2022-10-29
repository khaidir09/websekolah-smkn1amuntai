<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class TenagaAdministrasi extends Component
{
    use WithPagination;
    
    public $search;

    protected $updatesQueryString = ['search'];

    public function mount()
    {
        $this->search = request()->query('search', $this->search);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.tenaga-administrasi',[
            'staffs' => $this->search === null ?
            User::where('status', 'TAS')->paginate(10) :
            User::where('status', 'TAS')->where('name', 'like', '%' . $this->search . '%')->paginate(10)
        ]);
    }
}
