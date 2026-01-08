@props(['label' , 'name' , 'type'=>'input'])

<div class="mb-4">
    <label for="{{ $name }}">{{ $label }}</label>
    <input 
        type="{{ $type }}" 
        name="{{ $name }}" 
        id="{{ $name }}" 
        value="{{ old($name) }}"
        class="w-full border border-gray-300 px-3 py-2 rounded focus:outline"
        >
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>