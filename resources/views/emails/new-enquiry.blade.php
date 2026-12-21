<h2>{{ $kind === 'status' ? 'Lead status updated' : 'New website enquiry' }} — Patrozen</h2>
<p><strong>Name:</strong> {{ $lead->first_name }} {{ $lead->last_name }}</p>
<p><strong>Phone:</strong> {{ $lead->phone }}</p>
<p><strong>Email:</strong> {{ $lead->email ?? '—' }}</p>
<p><strong>Service:</strong> {{ $lead->metadata['service'] ?? '—' }}</p>
<p><strong>Budget:</strong> {{ $lead->metadata['budget'] ?? '—' }}</p>
<p><strong>Message:</strong> {{ $lead->metadata['message'] ?? $lead->description ?? '—' }}</p>
<p><strong>Source page:</strong> {{ $lead->metadata['attribution']['enquiry_path'] ?? $lead->metadata['attribution']['landing_path'] ?? 'website' }}</p>
<p><strong>Time:</strong> {{ $lead->created_at }}</p>
<p><a href="{{ url('/admin/leads/'.$lead->id) }}">Open lead in admin panel</a></p>
