@props([
    'title' => null,
    'subtitle' => null,
    'headerClass' => '',
    'bodyClass' => '',
    'footer' => null,
    'footerClass' => 'bg-transparent',
    'class' => '',
    'hover' => false,
    'shadow' => 'sm',
    'border' => true,
])

@php
    $shadowClasses = [
        'none' => 'shadow-none',
        'sm' => 'shadow-[0_2px_8px_rgba(0,0,0,0.08)]',
        'md' => 'shadow-[0_4px_12px_rgba(0,0,0,0.12)]',
        'lg' => 'shadow-[0_8px_24px_rgba(0,0,0,0.16)]',
        'xl' => 'shadow-[0_12px_32px_rgba(0,0,0,0.2)]',
        '2xl' => 'shadow-[0_16px_40px_rgba(0,0,0,0.24)]',
    ][$shadow] ?? 'shadow-[0_2px_8px_rgba(0,0,0,0.08)]';
    
    $borderClass = $border ? 'border border-[#e5e5e5]' : 'border-0';
    $hoverClass = $hover ? 'hover:shadow-[0_8px_24px_rgba(0,0,0,0.16)] transition-all duration-300' : '';
@endphp

<div {{ $attributes->merge(['class' => "bg-white rounded-2xl overflow-hidden $shadowClasses $borderClass $hoverClass $class"]) }} data-animate>
    @if($title || $subtitle || $header)
        <div class="px-6 py-4 border-b border-[#e5e5e5] {{ $headerClass }}">
            @if($title)
                <h3 class="text-lg font-semibold text-[#1d1d1f]">{{ $title }}</h3>
            @endif
            @if($subtitle)
                <p class="mt-1 text-sm text-[#86868b]">{{ $subtitle }}</p>
            @endif
            {{ $header ?? '' }}
        </div>
    @endif
    
    <div class="p-6 {{ $bodyClass }}">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="px-6 py-4 border-t border-[#e5e5e5] {{ $footerClass }}">
            {{ $footer }}
        </div>
    @endif
</div>
