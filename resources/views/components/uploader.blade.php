@props(['endpoint', 'purpose' => 'library', 'accept' => '', 'maxMb' => 0, 'multiple' => false, 'target' => null, 'label' => null, 'compact' => false])
<div data-uploader data-endpoint="{{ $endpoint }}" data-purpose="{{ $purpose }}" data-accept="{{ $accept }}" data-max-mb="{{ $maxMb }}" @if($multiple) data-multiple @endif @if($target) data-target="{{ $target }}" @endif>
  <label class="dropzone {{ $compact ? 'dropzone--compact' : '' }}" tabindex="0">
    <x-icon name="upload" :size="28" />
    <strong>{{ $label ?? __('Drop files here or click to browse') }}</strong>
    @if($maxMb)<span class="small muted">{{ __('Up to :mb MB each', ['mb' => $maxMb]) }}</span>@endif
    <input type="file" class="sr-only" tabindex="-1">
  </label>
  <div class="upload-list" aria-live="polite"></div>
</div>
