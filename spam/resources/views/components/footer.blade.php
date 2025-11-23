@props([
    'dark' => false,
    'sections' => [
        'company' => [
            'title' => 'Company',
            'links' => [
                ['label' => 'About Us', 'url' => '#'],
                ['label' => 'Careers', 'url' => '#'],
                ['label' => 'Blog', 'url' => '#'],
                ['label' => 'Press', 'url' => '#'],
            ]
        ],
        'support' => [
            'title' => 'Support',
            'links' => [
                ['label' => 'Help Center', 'url' => '#'],
                ['label' => 'Safety Center', 'url' => '#'],
                ['label' => 'Community Guidelines', 'url' => '#'],
            ]
        ],
        'legal' => [
            'title' => 'Legal',
            'links' => [
                ['label' => 'Cookies Policy', 'url' => '#'],
                ['label' => 'Privacy Policy', 'url' => '#'],
                ['label' => 'Terms of Service', 'url' => '#'],
                ['label' => 'Law Enforcement', 'url' => '#'],
            ]
        ]
    ],
    'socialLinks' => [
        ['icon' => 'fab fa-facebook-f', 'url' => '#', 'label' => 'Facebook'],
        ['icon' => 'fab fa-twitter', 'url' => '#', 'label' => 'Twitter'],
        ['icon' => 'fab fa-instagram', 'url' => '#', 'label' => 'Instagram'],
        ['icon' => 'fab fa-linkedin-in', 'url' => '#', 'label' => 'LinkedIn'],
        ['icon' => 'fab fa-github', 'url' => '#', 'label' => 'GitHub'],
    ],
    'logo' => null,
    'logoText' => 'Your Brand',
    'tagline' => 'Making the world a better place through superior technology.',
    'copyright' => '© ' . date('Y') . ' Your Company, Inc. All rights reserved.',
    'newsletter' => true,
])

@php
    $bgClass = $dark ? 'text-white' : 'text-white';
    $borderClass = $dark ? 'border-gray-800' : 'border-gray-200';
    $headingClass = $dark ? 'text-white' : 'text-white';
    $hoverClass = $dark ? 'hover:text-white' : 'hover:text-white';
    $inputClass = $dark ? 'bg-gray-800 border-gray-700 text-white focus:ring-indigo-500 focus:border-indigo-500' : 'border-gray-300 text-gray-900 focus:ring-indigo-500 focus:border-indigo-500';
    $buttonClass = $dark ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-indigo-600 hover:bg-indigo-700';
@endphp

<footer class="{{ $bgClass }} transition-colors duration-300" style="background: #0071e3; border: 1px solid #0071e3;" {{ $attributes }}>
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8">
        <div class="xl:grid xl:grid-cols-3 xl:gap-8">
            <!-- Left column -->
            <div class="space-y-8 xl:col-span-1">
                @if($logo)
                    <img class="h-10" src="{{ $logo }}" alt="{{ $logoText }}">
                @else
                    <h2 class="text-2xl font-bold {{ $headingClass }}">{{ $logoText }}</h2>
                @endif
                
                <p class="text-base {{ $dark ? 'text-gray-400' : 'text-gray-500' }}">
                    {{ $tagline }}
                </p>
                
                <div class="flex space-x-6">
                    @foreach($socialLinks as $social)
                        <a href="{{ $social['url'] }}" class="{{ $hoverClass }} text-gray-400 hover:text-gray-300" aria-label="{{ $social['label'] }}">
                            <span class="sr-only">{{ $social['label'] }}</span>
                            <i class="{{ $social['icon'] }} text-xl"></i>
                        </a>
                    @endforeach
                </div>
                
                @if($newsletter)
                    <div class="mt-8">
                        <h3 class="text-sm font-semibold {{ $headingClass }} tracking-wider uppercase">Subscribe to our newsletter</h3>
                        <p class="mt-4 text-base {{ $dark ? 'text-gray-400' : 'text-gray-500' }}">
                            The latest news, articles, and resources, sent to your inbox weekly.
                        </p>
                        <form class="mt-4 sm:flex sm:max-w-md">
                            <label for="email-address" class="sr-only">Email address</label>
                            <input type="email" name="email-address" id="email-address" autocomplete="email" required class="appearance-none min-w-0 w-full bg-white border border-transparent rounded-md py-2 px-4 text-base {{ $inputClass }} sm:max-w-xs" placeholder="Enter your email">
                            <div class="mt-3 rounded-md sm:mt-0 sm:ml-3 sm:flex-shrink-0">
                                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-base font-medium text-white {{ $buttonClass }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Subscribe
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
            
            <!-- Right columns -->
            <div class="mt-12 grid grid-cols-2 gap-8 xl:mt-0 xl:col-span-2">
                <div class="md:grid md:grid-cols-2 md:gap-8">
                    @foreach($sections as $section)
                        <div class="mt-12 md:mt-0">
                            <h3 class="text-sm font-semibold {{ $headingClass }} tracking-wider uppercase">
                                {{ $section['title'] }}
                            </h3>
                            <ul role="list" class="mt-4 space-y-4">
                                @foreach($section['links'] as $link)
                                    <li>
                                        <a href="{{ $link['url'] }}" class="text-base {{ $hoverClass }} {{ $dark ? 'text-gray-400' : 'text-gray-500' }} hover:text-gray-900">
                                            {{ $link['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Bottom bar -->
        <div class="mt-12 border-t {{ $borderClass }} pt-8">
            <p class="text-base {{ $dark ? 'text-gray-400' : 'text-gray-500' }} text-center">
                {{ $copyright }}
            </p>
            
            <!-- Language and currency selector -->
            <div class="mt-8 flex justify-center space-x-6">
                <div class="relative">
                    <button type="button" class="group bg-white rounded-md {{ $dark ? 'text-gray-400' : 'text-gray-500' }} hover:{{ $dark ? 'text-gray-500' : 'text-gray-900' }} inline-flex items-center text-sm font-medium focus:outline-none" id="language-menu" aria-expanded="false" aria-haspopup="true" x-data="{ open: false }" @click="open = !open">
                        <span>English (US)</span>
                        <svg class="ml-2 h-5 w-5 {{ $dark ? 'text-gray-500' : 'text-gray-400' }} group-hover:{{ $dark ? 'text-gray-500' : 'text-gray-500' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    
                    <!-- Dropdown menu -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-10" role="menu" aria-orientation="vertical" aria-labelledby="language-menu" style="display: none;">
                        <div class="py-1" role="none">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                English (US)
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                Español
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                Français
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                中文
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="relative">
                    <button type="button" class="group bg-white rounded-md {{ $dark ? 'text-gray-400' : 'text-gray-500' }} hover:{{ $dark ? 'text-gray-500' : 'text-gray-900' }} inline-flex items-center text-sm font-medium focus:outline-none" id="currency-menu" aria-expanded="false" aria-haspopup="true" x-data="{ open: false }" @click="open = !open">
                        <span>USD ($)</span>
                        <svg class="ml-2 h-5 w-5 {{ $dark ? 'text-gray-500' : 'text-gray-400' }} group-hover:{{ $dark ? 'text-gray-500' : 'text-gray-500' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    
                    <!-- Dropdown menu -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-10" role="menu" aria-orientation="vertical" aria-labelledby="currency-menu" style="display: none;">
                        <div class="py-1" role="none">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                USD ($)
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                EUR (€)
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                GBP (£)
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                JPY (¥)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
