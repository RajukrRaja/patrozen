<section class="ws-card crm-section">
    <div class="crm-card-heading">
        <div><h2>Invoices</h2><p>Billing history and payment status</p></div>
        @unless(request()->routeIs('portal.invoices.index'))
            <a class="crm-text-link" href="{{ route(auth()->user()->role === 'admin' ? 'admin.invoices.index' : 'portal.invoices.index') }}">View all →</a>
        @endunless
    </div>
    <div class="ws-table">
        <table>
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
        <div class="crm-pagination">{{ $invoices->withQueryString()->links() }}</div>
    @endif
</section>
