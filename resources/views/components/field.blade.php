@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false, 'autocomplete' => null, 'placeholder' => null])
@php($id = 'f_'.str_replace(['[',']','.'], '_', $name))
<div class="field">
  @if($label)<label class="label" for="{{ $id }}">{{ $label }}@if($required)<span aria-hidden="true"> *</span>@endif</label>@endif
  @if($type === 'password')
    <div class="input-group">
      <input class="input @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" type="password" @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif @if($required) required @endif @if($placeholder) placeholder="{{ $placeholder }}" @endif @error($name) aria-invalid="true" aria-describedby="{{ $id }}_e" @enderror {{ $attributes }}>
      <button type="button" class="toggle-pass" aria-label="{{ __('Show or hide password') }}"><x-icon name="eye" :size="18" /></button>
    </div>
  @elseif($type === 'textarea')
    <textarea class="textarea @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" @if($required) required @endif @if($placeholder) placeholder="{{ $placeholder }}" @endif @error($name) aria-invalid="true" aria-describedby="{{ $id }}_e" @enderror {{ $attributes }}>{{ old($name, $value) }}</textarea>
  @else
    <input class="input @error($name) is-invalid @enderror" id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif @if($required) required @endif @if($placeholder) placeholder="{{ $placeholder }}" @endif @error($name) aria-invalid="true" aria-describedby="{{ $id }}_e" @enderror {{ $attributes }}>
  @endif
  @if($hint)<span class="hint">{{ $hint }}</span>@endif
  @error($name)<span class="error" id="{{ $id }}_e">{{ $message }}</span>@enderror
</div>
