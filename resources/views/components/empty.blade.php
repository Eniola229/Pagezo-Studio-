@props(['icon' => 'folder-open', 'title', 'text' => null])
<div class="empty"><x-icon :name="$icon" :size="40" /><strong>{{ $title }}</strong>@if($text)<p>{{ $text }}</p>@endif {{ $slot }}</div>
