<section class="ws-card crm-section">
    <div class="crm-card-heading"><div><h2>Outstanding balances</h2><p>Unpaid sent invoices, by currency</p></div>
        <a class="crm-text-link" href="{{ auth()->user()->role === 'admin' ? route('admin.invoices.pending') : route('portal.invoices.index', ['status' => 'pending']) }}">View →</a>
    </div>
    <div class="crm-balance-list">
        @forelse($balances as $balance)
            <div class="crm-balance"><span>{{ $balance->currency }}</span><strong>{{ number_format($balance->outstanding, 2) }}</strong></div>
        @empty
            <div class="crm-empty">No outstanding sent invoices.</div>
        @endforelse
    </div>
</section>
