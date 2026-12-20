@php($isDataPage = request()->routeIs("portal.invoices.index"))
<section @if($isDataPage) class="crm-dataset" data-crm-dataset="portal-invoices" @else class="ws-card crm-section" @endif>
    @if($isDataPage)
        <div class="crm-data-toolbar">@include('partials.crm-data-tools')</div>
    @else
    <div class="crm-card-heading">
        <div><h2>Invoices</h2></div>
        @unless(request()->routeIs('portal.invoices.index'))
            <a class="crm-text-link" href="{{ route(auth()->user()->role === 'admin' ? 'admin.invoices.index' : 'portal.invoices.index') }}">View all →</a>
        @endunless
    </div>
    @endif
    <div class="ws-table @if($isDataPage) crm-data-scroll @endif">
        <table @if($isDataPage) class="crm-data-table" data-grid-table @endif>
            <thead><tr><th>Invoice</th><th>Status</th><th>Total</th><th>Balance</th><th>Due date</th></tr></thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td><a href="{{ route(auth()->user()->role === 'admin' ? 'admin.invoices.show' : 'portal.invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></td>
                        <td><span class="crm-status" data-status="{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></td>
                        <td class="crm-number">{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</td>
                        <td class="crm-number">{{ $invoice->currency }} {{ number_format($invoice->balance_due, 2) }}</td>
                        <td>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="crm-empty">No invoices available.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices instanceof \Illuminate\Contracts\Pagination\Paginator)
        @if($isDataPage && $invoices instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
            @include('partials.crm-data-footer', ['records' => $invoices->withQueryString()])
        @else
            <div class="crm-pagination">{{ $invoices->withQueryString()->links() }}</div>
        @endif
    @endif
</section>
