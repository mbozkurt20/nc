<?php

namespace App\Http\Livewire\Ui;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Portfolios extends Component
{

    protected $paginationTheme = 'bootstrap';
    use WithPagination;

    public function render()
    {
        $users = User::where('status',true)->where('freeze',false)->whereNotNull('full_name')->whereNotNull('photo')->paginate(9);
        return view('livewire.ui.portfolios',compact('users'));
    }
}
