<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Test</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen font-sans antialiased bg-base-200">
        

        <x-mary-nav sticky  full-width>
             <x-slot:brand>
            {{-- Drawer toggle for "main-drawer" --}}
                <label for="main-drawer" class="lg:hidden mr-3">
                    <x-mary-icon name="o-bars-3" class="cursor-pointer" />
                </label>

                {{-- Brand --}}
                <div class=' font-bold text-2xl tracking-tight'>
                    Blog-House
                </div>
            </x-slot:brand>

            <x-slot:actions>
                {{-- <x-mary-button label="Messages" icon="o-envelope" link="###" class="btn-ghost btn-sm" responsive /> --}}
                <livewire:layout.out/>
            </x-slot:actions>

        </x-mary-nav>
        
        {{-- The main content with `full-width` --}}
        <x-mary-main  full-width >

        {{-- This is a sidebar that works also as a drawer on small screens --}}
        {{-- Notice the `main-drawer` reference here --}}
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 border-r border-base-300 shadow-xl sidebar-scroll overflow-y-auto">

            {{-- User --}}
            @if($user = auth()->user())
                <x-mary-list-item :item="$user" value="name" sub-value="email" no-separator no-hover class="pt-2">
                 
                </x-mary-list-item>

                <x-mary-menu-separator />
                
            @endif

            {{-- Activates the menu item when a route matches the `link` property --}}
            <x-mary-menu activate-by-route class='p-2'>
                <x-mary-menu-item title="Home" icon="o-home" link="###" />
                <x-mary-menu-item title="Publishers" icon="o-book-open" />
                <x-mary-menu-item title="Readers" icon="o-eye" />
                
              
            

    {{-- <x-mary-menu-sub title="Users" icon="o-user"  >
        <x-mary-menu-item title="Publishers" icon="o-book-open" />
        <x-mary-menu-item title="Readers" icon="o-eye" />
    </x-mary-menu-sub> --}}

            </x-mary-menu>

          
        </x-slot:sidebar>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
       
        </x-slot:content>
    </x-mary-main>

    {{--  TOAST area --}}
    <x-mary-toast />
    </body>
</html>
