@props(['label', 'name', 'hint' => null, 'required' => false])

<div>
    <label for="{{ $name }}" class="field-label">
        {{ $label }}@if ($required)<span class="text-light-error" aria-hidden="true"> *</span>@endif
    </label>
    <div class="mt-1">
        {{ $slot }}
    </div>
    @if ($hint)
        <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
