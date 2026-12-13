@if ($paginator->hasPages())
<nav class="pagination" role="navigation" aria-label="Pagination">
  <span>Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
  <div class="pagination__links">
    @if ($paginator->onFirstPage())
      <span class="is-disabled" aria-disabled="true"><x-icon name="chevron-left" :size="16" class="arrow-flip" /></span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous"><x-icon name="chevron-left" :size="16" class="arrow-flip" /></a>
    @endif
    
    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="is-disabled">{{ $element }}</span>
      @endif
      
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="is-current" aria-current="page">{{ $page }}</span>
          @else
            <a href="{{ $url }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"><x-icon name="chevron-right" :size="16" class="arrow-flip" /></a>
    @else
      <span class="is-disabled" aria-disabled="true"><x-icon name="chevron-right" :size="16" class="arrow-flip" /></span>
    @endif
  </div>
</nav>
@endif