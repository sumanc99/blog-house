<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;



#[Layout('layouts.guest')]
class Home extends Component
{
    public function render()
    {
        return view('livewire.home');
    }

    public function login(): void{

        $this->redirect('login', navigate:true);
    }
    public function register(): void{

        $this->redirect('register', navigate:true);
    }
}
