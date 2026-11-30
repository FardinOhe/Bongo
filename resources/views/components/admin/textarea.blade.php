@props(['label', 'name', 'value' => null, 'rows' => 3, 'help' => null, 'required' => false])
@php($id = 'f_'.$name)
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-semibold text-navy">
        {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
    </label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-navy shadow-sm focus:border-royal focus:outline-none focus:ring-2 focus:ring-royal/20 {{ $errors->has($name) ? '!border-red-400' : '' }}">{{ old($name, $value) }}</textarea>
    @if($help)<p class="mt-1 text-xs text-slate-500">{{ $help }}</p>@endif
    @error($name)<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>
