<?php

namespace App\Http\Livewire\Ui;

use Livewire\Component;
use Livewire\WithPagination;

class Blog extends Component
{
    public $userId;

    protected $paginationTheme = 'bootstrap';
    use WithPagination;

    public function render()
    {
        $blogs = \App\Models\User\Blog\Blog::where('user_id',$this->userId)->where('status',true)->where('active',true)->paginate(3);
        return view('livewire.ui.blog',compact('blogs'));
    }
}
