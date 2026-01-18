@props([
    'label',
    'name',
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'required' => false,
    'icon' => null
])

<div class="space-y-2">
    <label for="{{ $name }}" class="block text-sm font-semibold text-gray-900 uppercase tracking-wide">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    
    <div class="relative">
        @if($icon)
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="{{ $icon }} text-gray-400"></i>
            </div>
        @endif
        
        <input 
            type="{{ $type }}" 
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            class="input-field w-full @if($icon) pl-12 @endif pr-4 py-4 rounded-xl bg-gray-50 border-2 border-gray-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-100 transition-all @error($name) border-red-500 @enderror"
            {{ $required ? 'required' : '' }}
        >
    </div>
    
    @error($name)
        <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            {{ $message }}
        </p>
    @enderror
</div>