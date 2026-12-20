<div class="crm-data-scroll ws-table" role="region" aria-label="{{ $tableLabel }}" tabindex="0">
    <table class="crm-data-table">
        <thead>
            <tr>
                <th scope="col">Lead</th>
                <th scope="col">Company</th>
                <th scope="col">Contact</th>
                <th scope="col">Status</th>
                <th scope="col">Priority</th>
                <th scope="col">Assigned to</th>
                <th scope="col">Next follow-up</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leads as $lead)
                <tr>
                    <td><a class="fw-semibold text-decoration-none" href="{{ route('admin.leads.show', $lead) }}">{{ trim($lead->first_name.' '.$lead->last_name) ?: 'Lead #'.$lead->id }}</a></td>
                    <td>{{ $lead->company_name ?: '—' }}</td>
                    <td><div>{{ $lead->email ?: '—' }}</div><small>{{ $lead->phone ?: '' }}</small></td>
                    <td><span class="crm-data-status">{{ $lead->status?->name ?? 'Unassigned' }}</span></td>
                    <td>{{ ucfirst($lead->priority ?: 'medium') }}</td>
                    <td>{{ $lead->assignee?->name ?? 'Unassigned' }}</td>
                    <td>
                        @if($lead->next_follow_up_at)
                            <span @if($overdue ?? false) class="text-danger" @endif>{{ $lead->next_follow_up_at->format('d M Y, h:i A') }}</span>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        <div class="crm-data-row-actions">
                            <a class="crm-data-button" href="{{ route('admin.leads.show', $lead) }}">View</a>
                            <a class="crm-data-button" href="{{ route('admin.leads.edit', $lead) }}">Edit</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4">{{ $emptyMessage }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
