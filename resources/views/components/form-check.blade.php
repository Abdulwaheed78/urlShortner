@props(['name', 'label'])

<div class="mb-3">
    <label class="form-check">
        <input class="form-check-input" type="checkbox" name="{{ $name }}" value="1" {{ old($name) ? 'checked' : '' }}>
        <span class="form-check-label">{{ $label }}</span>
    </label>
    @error($name)
    <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>
