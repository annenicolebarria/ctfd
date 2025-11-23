@props(['size' => 'md', 'color' => 'primary', 'class' => ''])

@php
    $sizeClasses = [
        'sm' => 'h-4 w-4 border-2',
        'md' => 'h-8 w-8 border-4',
        'lg' => 'h-12 w-12 border-4',
    ][$size] ?? 'h-8 w-8 border-4';
    
    $colorClasses = [
        'primary' => 'border-t-blue-500',
        'secondary' => 'border-t-gray-500',
        'success' => 'border-t-green-500',
        'danger' => 'border-t-red-500',
        'warning' => 'border-t-yellow-500',
        'info' => 'border-t-cyan-500',
        'light' => 'border-t-gray-200',
        'dark' => 'border-t-gray-800',
    ][$color] ?? 'border-t-blue-500';
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center justify-center ' . $class]) }}>
    <div class="animate-spin rounded-full border-solid border-gray-200 {{ $sizeClasses }} {{ $colorClasses }}" style="border-top-color: transparent;"></div>
</div>
