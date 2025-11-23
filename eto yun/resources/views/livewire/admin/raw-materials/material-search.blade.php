<div x-data="{ open: false, activeIndex: -1 }" class="relative">
    <label class="form-label">{{ $placeholder }} <span class="text-danger">*</span></label>
    
    <input
        type="text"
        class="form-control"
        placeholder="{{ $placeholder }}"
        wire:model.debounce.250ms="query"
        x-on:input="open = $wire.query.length > 0"
        x-on:keydown.arrow-down.prevent="
            if (open && $wire.results.length) { 
                activeIndex = (activeIndex + 1) % $wire.results.length 
            }"
        x-on:keydown.arrow-up.prevent="
            if (open && $wire.results.length) { 
                activeIndex = (activeIndex - 1 + $wire.results.length) % $wire.results.length 
            }"
        x-on:keydown.enter.prevent="
            if (open && activeIndex >= 0) { 
                $wire.pick($wire.results[activeIndex].id); 
                open = false; 
                activeIndex = -1 
            }"
        x-on:focus="open = $wire.query.length > 0"
        autocomplete="off"
    />

    <!-- Debug info -->
    <div class="text-muted small mt-1">
        Query: "{{ $query }}" | Results: {{ count($results) }} | Open: <span x-text="open"></span>
    </div>

    {{-- Dropdown --}}
    <div
        x-show="open && $wire.results.length"
        x-transition
        class="absolute left-0 right-0 mt-1 max-h-60 overflow-auto rounded-md border bg-white shadow-lg z-50"
        style="z-index: 9999 !important;"
    >
        @foreach($results as $i => $item)
            <div
                class="px-3 py-2 cursor-pointer hover:bg-gray-100"
                :class="{ 'bg-gray-100': activeIndex === {{ $i }} }"
                x-on:mouseenter="activeIndex = {{ $i }}"
                x-on:mousedown.prevent="$wire.pick({{ $item['id'] }}); open = false; activeIndex = -1"
            >
                {{ $item[$fieldName] }}
            </div>
        @endforeach
    </div>

    {{-- Hidden field to submit selected id with the form --}}
    <input type="hidden" name="{{ $fieldName }}_id" value="{{ $selectedId }}">
    @error($fieldName . '_id') 
        <span class="text-danger">{{ $message }}</span> 
    @enderror
</div>