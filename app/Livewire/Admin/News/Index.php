<?php

namespace App\Livewire\Admin\News;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('اخبار')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.news.index');
    }
}
