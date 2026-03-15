<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<x-mary-card separator class="border border-gray-300 bg-gray-100 " body-class="">

    <x-slot:title >
        <span>Post Details</span>
    </x-slot:title>

     <x-slot:actions>
        <x-mary-icon 
            name="o-trash" 
            class="w-5 h-5 text-red-600 cursor-pointer" 
        />
        <x-mary-icon 
            name="o-pencil-square" 
            class="w-5 h-5 text-gray-600 cursor-pointer" 
        />
       
    </x-slot:actions>

    <div class="space-y-2">
        <h2 class="text-lg font-bold">Title: Laravel SPA Navigation</h2>

        <p class="text-sm">
            Content: This post explains how to build SPA-like navigation using Livewire.
        </p>

        <p class="text-xs text-gray-700">
            Author: Sulaiman
        </p>
    </div>

</x-mary-card>
