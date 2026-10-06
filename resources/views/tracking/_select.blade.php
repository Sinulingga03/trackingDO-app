<div>
    <label>{{ $label }}</label>
    <select name="{{ $name }}" {{ !empty($required) ? 'required' : '' }}
        class="{{ $errors->has($name) ? 'invalid' : '' }}">
        <option value="">-- Pilih --</option>
        @foreach ($list as $v)
            <option value="{{ $v }}" {{ $value === $v ? 'selected' : '' }}>{{ $v }}</option>
        @endforeach
        @if ($value && !$list->contains($value))
            <option value="{{ $value }}" selected>{{ $value }}</option>
        @endif
    </select>
</div>