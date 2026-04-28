<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.app-layout')]
class Test extends Component
{
    public function render()
    {
        return view('livewire.test');
    }
}
