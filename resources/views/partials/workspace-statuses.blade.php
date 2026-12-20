<section class="ws-card crm-section">
    <div class="crm-card-heading"><div><h2>Project distribution</h2><p>Current projects by status</p></div></div>
    @php($statusTotal = array_sum($projectStatuses))
    <div class="crm-distribution">
        <div class="crm-distribution-total"><strong>{{ number_format($statusTotal) }}</strong><span>Total projects</span></div>
        <div class="crm-status-stack" aria-hidden="true">
            @foreach($projectStatuses as $status => $count)
                <span data-status="{{ $status }}" style="flex: {{ (int) $count }}"></span>
            @endforeach
        </div>
        <div class="crm-status-list">
            @forelse($projectStatuses as $status => $count)
                <div><span><i data-status="{{ $status }}"></i>{{ str_replace('_', ' ', ucfirst($status)) }}</span><strong>{{ number_format($count) }}</strong></div>
            @empty
                <p>No projects yet.</p>
            @endforelse
        </div>
    </div>
</section>
