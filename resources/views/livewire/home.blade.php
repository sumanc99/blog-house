<div class="text-justify p-2">   
    Welcome to Blog House, your premier destination for insightful commentary on today’s most relevant and trending topics. 
    <div class="flex flex-row sm:justify-center items-center m-2">
        <x-primary-button class="m-3" wire:click='login'>
            {{ __('Log in') }}
        </x-primary-button>
        

        <x-nav-link wire:click='register'>
             {{ __('Register') }}
        </x-nav-link>
    </div>

</div>


{{-- <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
    {{ __('Dashboard') }}
</x-nav-link> --}}
