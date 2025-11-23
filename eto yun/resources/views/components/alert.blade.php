@props([
    'type' => 'info',
    'dismissible' => true,
    'icon' => null,
    'title' => null,
])

@php
    // Type classes
    $typeClasses = [
        'info' => 'bg-blue-50 text-blue-800',
        'success' => 'bg-green-50 text-green-800',
        'warning' => 'bg-yellow-50 text-yellow-800',
        'danger' => 'bg-red-50 text-red-800',
        'dark' => 'bg-gray-800 text-white',
    ][$type] ?? 'bg-blue-50 text-blue-800';
    
    // Icon classes
    $iconClasses = [
        'info' => 'text-blue-400',
        'success' => 'text-green-400',
        'warning' => 'text-yellow-400',
        'danger' => 'text-red-400',
        'dark' => 'text-gray-400',
    ][$type] ?? 'text-blue-400';
    
    // Default icon if not provided
    $defaultIcons = [
        'info' => 'fas fa-info-circle',
        'success' => 'fas fa-check-circle',
        'warning' => 'fas fa-exclamation-triangle',
        'danger' => 'fas fa-times-circle',
        'dark' => 'fas fa-bell',
    ];
    
    $icon = $icon ?? ($defaultIcons[$type] ?? 'fas fa-info-circle');
    
    // Unique ID for dismissible alerts
    $alertId = 'alert-' . uniqid();
@endphp

<div {{ $attributes->merge(['class' => 'rounded-md p-4 mb-4', 'id' => $dismissible ? $alertId : null]) }} x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95">
    <div class="flex">
        @if($icon)
            <div class="flex-shrink-0">
                <i class="{{ $icon }} h-5 w-5 {{ $iconClasses }}" aria-hidden="true"></i>
            </div>
        @endif
        <div class="ml-3 flex-1">
            @if($title)
                <h3 class="text-sm font-medium">{{ $title }}</h3>
            @endif
            <div class="{{ $title ? 'mt-2' : '' }}">
                <p class="text-sm">{{ $slot }}</p>
            </div>
        </div>
        @if($dismissible)
            <div class="ml-auto pl-3">
                <div class="-mx-1.5 -my-1.5">
                    <button type="button" @click="show = false" class="inline-flex rounded-md p-1.5 focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $type === 'dark' ? 'text-white hover:bg-gray-700 focus:ring-gray-500' : 'hover:bg-opacity-30 focus:ring-offset-blue-50 focus:ring-blue-500' }}">
                        <span class="sr-only">Dismiss</span>
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>

@if($dismissible)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertElement = document.getElementById('{{ $alertId }}');
            if (alertElement) {
                const closeButton = alertElement.querySelector('button');
                if (closeButton) {
                    closeButton.addEventListener('click', function() {
                        alertElement.style.display = 'none';
                        // Remove from localStorage if needed
                        if (localStorage) {
                            const dismissedAlerts = JSON.parse(localStorage.getItem('dismissedAlerts') || '[]');
                            if (!dismissedAlerts.includes('{{ $alertId }}')) {
                                dismissedAlerts.push('{{ $alertId }}');
                                localStorage.setItem('dismissedAlerts', JSON.stringify(dismissedAlerts));
                            }
                        }
                    });
                }
            }
        });
    </script>
@endif
