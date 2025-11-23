@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'left',
    'fullWidth' => false,
    'rounded' => 'md',
    'loading' => false,
    'disabled' => false,
    'href' => null,
])

@php
    // Base classes
    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-opacity-50 disabled:opacity-70 disabled:cursor-not-allowed';
    
    // Variant classes
    $variantClasses = [
        'primary' => 'bg-[#0071e3] text-white hover:bg-[#0077ED] focus:ring-[#0071e3]',
        'secondary' => 'bg-[#f5f5f7] text-[#1d1d1f] hover:bg-[#e8e8ed] focus:ring-[#86868b]',
        'success' => 'bg-[#34c759] text-white hover:bg-[#30b753] focus:ring-[#34c759]',
        'danger' => 'bg-[#ff3b30] text-white hover:bg-[#ff453a] focus:ring-[#ff3b30]',
        'warning' => 'bg-[#ff9500] text-white hover:bg-[#ff9f0a] focus:ring-[#ff9500]',
        'info' => 'bg-[#5ac8fa] text-white hover:bg-[#64d2ff] focus:ring-[#5ac8fa]',
        'light' => 'bg-[#f5f5f7] text-[#1d1d1f] hover:bg-[#e8e8ed] focus:ring-[#86868b]',
        'dark' => 'bg-[#1d1d1f] text-white hover:bg-[#2d2d2f] focus:ring-[#1d1d1f]',
        'outline-primary' => 'border-2 border-[#0071e3] text-[#0071e3] hover:bg-[#0071e3]/10 focus:ring-[#0071e3]/20',
        'outline-secondary' => 'border-2 border-[#86868b] text-[#1d1d1f] hover:bg-[#f5f5f7] focus:ring-[#86868b]/20',
        'link' => 'text-[#0071e3] hover:text-[#0077ED] hover:underline focus:ring-0 p-0',
    ][$variant] ?? 'bg-[#0071e3] text-white hover:bg-[#0077ED] focus:ring-[#0071e3]';
    
    // Size classes
    $sizeClasses = [
        'xs' => 'px-3 py-1.5 text-xs',
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-base',
        'xl' => 'px-8 py-4 text-lg',
    ][$size] ?? 'px-5 py-2.5 text-sm';
    
    // Rounded classes
    $roundedClasses = [
        'none' => 'rounded-none',
        'sm' => 'rounded-md',
        'md' => 'rounded-lg',
        'lg' => 'rounded-xl',
        'xl' => 'rounded-2xl',
        'full' => 'rounded-full',
    ][$rounded] ?? 'rounded-lg';
    
    // Width class
    $widthClass = $fullWidth ? 'w-full' : '';
    
    // Combine all classes
    $classes = "$baseClasses $variantClasses $sizeClasses $roundedClasses $widthClass";
    
    // Icon size classes
    $iconSizeClasses = [
        'xs' => 'h-3.5 w-3.5',
        'sm' => 'h-4 w-4',
        'md' => 'h-4.5 w-4.5',
        'lg' => 'h-5 w-5',
        'xl' => 'h-6 w-6',
    ][$size] ?? 'h-4.5 w-4.5';
    
    // Loading spinner
    $loadingSpinner = $loading ? '<svg class="animate-spin -ml-1 mr-2 ' . $iconSizeClasses . ' text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>' : '';
    
    // Icon element
    $iconElement = $icon ? '<i class="' . $icon . ' ' . $iconSizeClasses . ' ' . ($iconPosition === 'left' ? 'mr-2' : 'ml-2') . '"></i>' : '';
    
    // Content with icon
    $content = $slot->isNotEmpty() ? $slot->toHtml() : '';
    
    if ($icon && $iconPosition === 'left') {
        $content = $loading ? $loadingSpinner . $content : $iconElement . $content;
    } else if ($icon && $iconPosition === 'right') {
        $content = $loading ? $content . $loadingSpinner : $content . $iconElement;
    } else if ($loading) {
        $content = $loadingSpinner . $content;
    }
    
    // Disabled state
    $disabled = $loading ? true : $disabled;
    
    // If href is provided, render as anchor tag
    $tag = $href ? 'a' : 'button';
    $hrefAttr = $href ? 'href="' . $href . '"' : '';
    
    // Merge attributes
    $attributes = $attributes->merge([
        'class' => $classes,
        'type' => $type,
        'disabled' => $disabled,
    ]);
@endphp

<{{ $tag }} {{ $attributes }} {{ $hrefAttr }}>
    {!! $content !!}
</{{ $tag }}>
