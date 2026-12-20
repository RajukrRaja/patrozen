<footer class="crm-data-footer">
    <span data-grid-selection aria-live="polite" hidden>0 selected</span>
    <button type="button" class="crm-data-button crm-data-export" data-grid-export hidden><i class="bi bi-download" aria-hidden="true"></i> Export selected</button>
    <span class="crm-data-footer-spacer"></span>
    <span class="crm-data-range">{{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }} of {{ number_format($records->total()) }}</span>
    <nav class="crm-data-pagination" aria-label="Table pagination">
        @if($records->onFirstPage())
            <span class="crm-data-page disabled" aria-disabled="true"><i class="bi bi-chevron-left" aria-hidden="true"></i></span>
        @else
            <a class="crm-data-page" href="{{ $records->previousPageUrl() }}" aria-label="Previous page"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
        @endif
        <span>{{ $records->currentPage() }} / {{ $records->lastPage() }}</span>
        @if($records->hasMorePages())
            <a class="crm-data-page" href="{{ $records->nextPageUrl() }}" aria-label="Next page"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
        @else
            <span class="crm-data-page disabled" aria-disabled="true"><i class="bi bi-chevron-right" aria-hidden="true"></i></span>
        @endif
    </nav>
</footer>
