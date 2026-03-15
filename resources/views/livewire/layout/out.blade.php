<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<button wire:click="logout" class="btn-ghost btn-sm">
    <x-mary-icon name="o-arrow-right-on-rectangle" class="w-5 h-5" />
    logout
</button>


