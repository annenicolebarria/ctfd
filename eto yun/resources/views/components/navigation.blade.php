@props([
    'sticky' => true,
    'logo' => null,
    'logoText' => 'Your Brand',
    'navLinks' => [],
    'ctaButton' => null,
    'mobileMenuButton' => true,
    'userMenu' => null,
    'search' => false,
    'themeSwitcher' => false,
    'class' => '',
])

@php
    $stickyClass = $sticky ? 'sticky top-0 z-50' : '';
    $containerClass = 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8';
    $navClass = 'relative bg-white shadow-sm';
    $mobileMenuOpen = false;
@endphp

<nav x-data="{ open: false, scrolled: window.scrollY > 10 }" @scroll.window="scrolled = window.scrollY > 10" class="{{ $navClass }} {{ $stickyClass }} transition-all duration-300" :class="{ 'shadow-lg': scrolled }" {{ $attributes }}>
    <div class="{{ $containerClass }}">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ url('/') }}" class="flex items-center">
                    @if($logo)
                        <img class="h-8 w-auto" src="{{ $logo }}" alt="{{ $logoText }}">
                    @else
                        <span class="text-xl font-bold text-gray-900">{{ $logoText }}</span>
                    @endif
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:ml-6 md:flex md:space-x-8">
                @foreach($navLinks as $link)
                    @if(isset($link['children']))
                        <!-- Dropdown -->
                        <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                            <button type="button" class="group inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs($link['active'] ?? []) ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} text-sm font-medium">
                                <span>{{ $link['label'] }}</span>
                                <svg class="ml-2 h-5 w-5 text-gray-400 group-hover:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1" class="absolute z-10 -ml-4 mt-3 transform px-2 w-screen max-w-md sm:px-0 lg:ml-0 lg:left-1/2 lg:-translate-x-1/2">
                                <div class="rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 overflow-hidden">
                                    <div class="relative grid gap-6 bg-white px-5 py-6 sm:gap-8 sm:p-8">
                                        @foreach($link['children'] as $child)
                                            <a href="{{ $child['url'] }}" class="-m-3 p-3 flex items-start rounded-lg hover:bg-gray-50">
                                                @if(isset($child['icon']))
                                                    <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-md bg-indigo-500 text-white sm:h-12 sm:w-12">
                                                        <i class="{{ $child['icon'] }} text-lg"></i>
                                                    </div>
                                                @endif
                                                <div class="ml-4">
                                                    <p class="text-base font-medium text-gray-900">{{ $child['label'] }}</p>
                                                    @if(isset($child['description']))
                                                        <p class="mt-1 text-sm text-gray-500">{{ $child['description'] }}</p>
                                                    @endif
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ $link['url'] }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs($link['active'] ?? []) ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} text-sm font-medium">
                            {{ $link['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>

            <!-- Right side elements -->
            <div class="flex items-center">
                @if($search)
                    <!-- Search -->
                    <div class="flex-1 flex items-center justify-center px-2 lg:ml-6 lg:justify-end">
                        <div class="max-w-lg w-full lg:max-w-xs">
                            <label for="search" class="sr-only">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input id="search" name="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Search" type="search">
                            </div>
                        </div>
                    </div>
                @endif

                @if($themeSwitcher)
                    <!-- Theme switcher -->
                    <div class="ml-4 flex items-center md:ml-6">
                        <button type="button" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <span class="sr-only">Toggle dark mode</span>
                            <i class="fas fa-moon text-lg"></i>
                        </button>
                    </div>
                @endif

                @if($ctaButton)
                    <!-- CTA Button -->
                    <div class="ml-4 flex items-center md:ml-6">
                        <x-button :href="$ctaButton['url'] ?? '#'" :variant="$ctaButton['variant'] ?? 'primary'" :size="$ctaButton['size'] ?? 'md'">
                            {{ $ctaButton['label'] ?? 'Get Started' }}
                        </x-button>
                    </div>
                @endif

                @if($mobileMenuButton)
                    <!-- Mobile menu button -->
                    <div class="-mr-2 flex items-center md:hidden">
                        <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500" aria-expanded="false">
                            <span class="sr-only">Open main menu</span>
                            <!-- Icon when menu is closed -->
                            <svg x-show="!open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <!-- Icon when menu is open -->
                            <svg x-show="open" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile menu, show/hide based on menu state -->
    <div x-show="open" class="md:hidden" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
        <div class="pt-2 pb-3 space-y-1">
            @foreach($navLinks as $link)
                @if(isset($link['children']))
                    <!-- Mobile dropdown -->
                    <div x-data="{ open: false }" class="px-2 pt-2 pb-3 space-y-1">
                        <button @click="open = !open" type="button" class="group w-full flex items-center px-3 py-2 text-base font-medium rounded-md {{ request()->routeIs($link['active'] ?? []) ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <span>{{ $link['label'] }}</span>
                            <svg :class="{ 'text-gray-400 rotate-90': open, 'text-gray-300': !open }" class="ml-auto h-5 w-5 transform group-hover:text-gray-400 transition-colors ease-in-out duration-150" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M6 6L14 10L6 14V6Z" fill="currentColor" />
                            </svg>
                        </button>
                        <div x-show="open" class="mt-2 space-y-2 pl-5">
                            @foreach($link['children'] as $child)
                                <a href="{{ $child['url'] }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50">
                                    {{ $child['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $link['url'] }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs($link['active'] ?? []) ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach
        </div>
        
        @if($userMenu)
            <div class="pt-4 pb-3 border-t border-gray-200">
                <div class="flex items-center px-4">
                    <div class="flex-shrink-0">
                        <img class="h-10 w-10 rounded-full" src="{{ $userMenu['avatar'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($userMenu['name'] ?? 'User') . '&background=random' }}" alt="">
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-gray-800">{{ $userMenu['name'] ?? 'User' }}</div>
                        <div class="text-sm font-medium text-gray-500">{{ $userMenu['email'] ?? '' }}</div>
                    </div>
                </div>
                <div class="mt-3 space-y-1">
                    @foreach($userMenu['links'] ?? [] as $link)
                        <a href="{{ $link['url'] }}" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    @if(isset($userMenu['logout']))
                        <form method="POST" action="{{ $userMenu['logout']['url'] ?? '#' }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                                {{ $userMenu['logout']['label'] ?? 'Sign out' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>
</nav>
