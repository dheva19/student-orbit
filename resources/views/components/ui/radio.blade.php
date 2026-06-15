@props([
    'name'        => null,
    'id'          => null,
    'value'       => null,
    'checked'     => false,
    'disabled'    => false,
    'label'       => null,
    'description' => null,
])

<label class="form-check" @if($disabled) style="opacity:0.6;cursor:not-allowed;" @endif>
    <input
        type="radio"
        class="form-check-input form-radio"
        @if($name) name="{{ $name }}" @endif
        @if($id) id="{{ $id }}" @endif
        @if($value !== null) value="{{ $value }}" @endif
        @if($checked) checked @endif
        @if($disabled) disabled @endif
        {{ $attributes->except(['class', 'name', 'id', 'value', 'checked', 'disabled']) }}
    >
    @if($label || $description || $slot->isNotEmpty())
        <span>
            @if($label)
                <span class="form-check-label">{{ $label }}</span>
            @else
                <span class="form-check-label">{{ $slot }}</span>
            @endif
            @if($description)
                <span class="form-check-description">{{ $description }}</span>
            @endif
        </span>
    @endif
</label>
