<?php

namespace App\Livewire;

use Livewire\Component;

class DemoPage extends Component
{
    public function render()
    {
        return view('livewire.demo-page')->layout('components.layouts.public');
    }
}
