@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <div class="text-muted small mb-1">Lead #{{ $lead->id }}</div>

            <h2 class="mb-1">
                {{ $lead->first_name }} {{ $lead->last_name }}
            </h2>

            <p class="text-muted mb-0">
                {{ $lead->company_name ?: 'No company specified' }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ url('/admin/leads') }}"
               class="btn btn-outline-secondary">
                Back
            </a>

            <a href="{{ url('/admin/leads/'.$lead->id.'/edit') }}"
               class="btn btn-primary">
                Edit Lead
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Left Column --}}
        <div class="col-xl-8">

            {{-- Lead Overview --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Lead Overview</h5>
                </div>

                <div class="card-body">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Full Name</div>
                            <div class="fw-semibold">
                                {{ $lead->first_name }} {{ $lead->last_name }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Email</div>
                            <div>
                                @if($lead->email)
                                    <a href="mailto:{{ $lead->email }}">
                                        {{ $lead->email }}
                                    </a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        {{-- Phone and WhatsApp --}}
                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Phone & WhatsApp</div>

                            @if($lead->phone)
                                @php
                                    // Keep only digits for the WhatsApp URL.
                                    $whatsappPhone = preg_replace('/\\D+/', '', (string) $lead->phone);

                                    // Normalize common Indian phone formats.
                                    if (strlen($whatsappPhone) === 10) {
                                        $whatsappPhone = '91' . $whatsappPhone;
                                    } elseif (
                                        strlen($whatsappPhone) === 11
                                        && str_starts_with($whatsappPhone, '0')
                                    ) {
                                        $whatsappPhone = '91' . substr($whatsappPhone, 1);
                                    }

                                    $whatsappName = trim(
                                        ($lead->first_name ?? '') . ' ' .
                                        ($lead->last_name ?? '')
                                    );

                                    $whatsappMessage = "Hello " . ($lead->company_name ?: ($whatsappName ?: 'there')) . ",\n\n"
                                        . "Greetings from Panatomics!\n\n"
                                        . "We help businesses strengthen their online presence through professional website development, Shopify store development, mobile app development, and digital marketing solutions.\n\n"
                                        . "We would love to understand your business goals and explore how we can help "
                                        . ($lead->company_name ?: 'your business')
                                        . " attract more customers and grow online.\n\n"
                                        . "Would you be available for a brief conversation at your convenience?\n\n"
                                        . "Best regards,\n"
                                        . "Team Panatomics";

                                    $whatsappUrl = 'https://wa.me/' . $whatsappPhone
                                        . '?text=' . urlencode($whatsappMessage);
                                @endphp

                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <a href="tel:{{ $lead->phone }}" class="text-decoration-none">
                                        {{ $lead->phone }}
                                    </a>
                                </div>

                                @if($whatsappPhone)
                                    <div class="mt-3">
                                        <label for="whatsappMessage" class="form-label small fw-semibold">
                                            WhatsApp Message (you can edit this)
                                        </label>
                                        <textarea
                                            id="whatsappMessage"
                                            class="form-control form-control-sm"
                                            rows="8"
                                            style="resize: vertical; min-height: 150px;"
                                        >{{ $whatsappMessage }}</textarea>

                                        <button
                                            type="button"
                                            id="openWhatsAppButton"
                                            data-phone="{{ $whatsappPhone }}"
                                            class="btn btn-success btn-sm mt-2"
                                            onclick="openLeadWhatsApp(this)">
                                            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>
                                            Open WhatsApp with Message
                                        </button>
                                        <div class="small text-muted mt-2">
                                            Edit the message above before opening WhatsApp. The message will not be sent automatically.
                                            After you send it in WhatsApp, return here and mark the lead as contacted.
                                        </div>

                                        <form method="POST"
                                              action="{{ url('/admin/leads/'.$lead->id.'/mark-contacted') }}"
                                              class="mt-3"
                                              onsubmit="return confirm('Have you sent the WhatsApp message to this lead? Mark this lead as Contacted?')">
                                            @csrf
                                            <input type="hidden" name="contact_method" value="whatsapp">
                                            <button type="submit"
                                                    class="btn btn-outline-success btn-sm w-100">
                                                <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                                                Mark as Contacted (WhatsApp Sent)
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @else
                                <span class="text-muted">No phone number available</span>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Alternate Phone</div>
                            <div>{{ $lead->alternate_phone ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Job Title</div>
                            <div>{{ $lead->job_title ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Company</div>
                            <div>{{ $lead->company_name ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Website</div>
                            <div>
                                @if($lead->company_website)
                                    <a href="{{ $lead->company_website }}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        {{ $lead->company_website }}
                                    </a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Industry</div>
                            <div>{{ $lead->industry ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="text-muted small mb-1">Company Size</div>
                            <div>{{ $lead->company_size ?: '—' }}</div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Address --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Address</h5>
                </div>

                <div class="card-body">
                    <p class="mb-1">{{ $lead->address_line_1 ?: '' }}</p>
                    <p class="mb-1">{{ $lead->address_line_2 ?: '' }}</p>

                    <p class="mb-0">
                        {{ collect([
                            $lead->city,
                            $lead->state,
                            $lead->postal_code,
                            $lead->country
                        ])->filter()->implode(', ') ?: 'No address provided' }}
                    </p>
                </div>
            </div>

            @if(data_get($lead->metadata, 'attribution'))
            <section class="card mb-3">
                <div class="card-body">
                    <h5>Enquiry source</h5>
                    <dl class="mb-0">
                    @foreach(['utm_source'=>'Source', 'utm_medium'=>'Medium', 'utm_campaign'=>'Campaign', 'referrer_host'=>'Referring site', 'landing_path'=>'First page', 'enquiry_path'=>'Enquiry page'] as $key => $label)
                        @if($value = data_get($lead->metadata, 'attribution.'.$key))
                            <dt>{{ $label }}</dt><dd class="text-break">{{ $value }}</dd>
                        @endif
                    @endforeach
                    </dl>
                </div>
            </section>
            @endif
            {{-- Description and Lost Reason --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Description & Lost Reason</h5>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-muted small mb-1">Description</div>

                        <p class="mb-0" style="white-space: pre-line">
                            {{ $lead->description ?: 'No description provided.' }}
                        </p>
                    </div>

                    <hr>

                    <div>
                        <div class="text-muted small mb-1">Lost Reason</div>

                        <p class="mb-0" style="white-space: pre-line">
                            {{ $lead->lost_reason ?: '—' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Status History --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Status History</h5>
                </div>

                <div class="card-body">
                    @php
                        $statusHistories = $lead->statusHistories
                            ->sortByDesc(function ($history) {
                                return $history->changed_at
                                    ?? $history->created_at;
                            });
                    @endphp

                    @forelse($statusHistories as $history)
                        @php
                            $historyDate = $history->changed_at
                                ?? $history->created_at;

                            $formattedHistoryDate = '—';

                            if ($historyDate) {
                                try {
                                    $formattedHistoryDate = \Carbon\Carbon::parse(
                                        $historyDate
                                    )->format('d M Y, h:i A');
                                } catch (\Throwable $e) {
                                    $formattedHistoryDate = (string) $historyDate;
                                }
                            }
                        @endphp

                        <div class="d-flex gap-3 pb-3 mb-3 border-bottom">
                            <div class="rounded-circle bg-light p-2 align-self-start">
                                <span class="text-primary">●</span>
                            </div>

                            <div class="flex-grow-1">
                                <div class="fw-semibold">
                                    {{ $history->from_status_id
                                        ? 'Status changed'
                                        : 'Lead created' }}
                                </div>

                                <div class="small text-muted">
                                    {{ $formattedHistoryDate }}
                                </div>

                                @if($history->remarks)
                                    <div class="mt-1">
                                        {{ $history->remarks }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            No status history available.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Lead Notes --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Notes</h5>
                </div>

                <div class="card-body">
                    @forelse($lead->notes as $note)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="text-muted small mb-1">
                                @if($note->created_at)
                                    {{ \Carbon\Carbon::parse($note->created_at)->format('d M Y, h:i A') }}
                                @endif
                            </div>

                            <div style="white-space: pre-line">
                                {{ $note->content
                                    ?? $note->note
                                    ?? $note->description
                                    ?? '—' }}
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No notes available.</p>
                    @endforelse
                </div>
            </div>

            {{-- Activities --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Activities</h5>
                </div>

                <div class="card-body">
                    @forelse($lead->activities as $activity)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="fw-semibold">
                                {{ $activity->title
                                    ?? $activity->subject
                                    ?? $activity->type
                                    ?? 'Activity' }}
                            </div>

                            <div class="small text-muted">
                                @if($activity->created_at)
                                    {{ \Carbon\Carbon::parse($activity->created_at)->format('d M Y, h:i A') }}
                                @endif
                            </div>

                            @if($activity->description)
                                <div class="mt-1">
                                    {{ $activity->description }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            No activities available.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Tasks --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Tasks</h5>
                </div>

                <div class="card-body">
                    @forelse($lead->tasks as $task)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="fw-semibold">
                                {{ $task->title ?? $task->name ?? 'Task' }}
                            </div>

                            <div class="small text-muted">
                                Status: {{ $task->status ?? '—' }}
                            </div>

                            @if($task->due_at ?? $task->due_date ?? null)
                                <div class="small text-muted">
                                    Due:
                                    {{ \Carbon\Carbon::parse(
                                        $task->due_at ?? $task->due_date
                                    )->format('d M Y, h:i A') }}
                                </div>
                            @endif

                            @if($task->description)
                                <div class="mt-1">
                                    {{ $task->description }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No tasks available.</p>
                    @endforelse
                </div>
            </div>

            {{-- Attachments --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Attachments</h5>
                </div>

                <div class="card-body">
                    @forelse($lead->attachments as $attachment)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-3">
                            <div>
                                <div class="fw-semibold">
                                    {{ $attachment->file_name ?? 'Attachment' }}
                                </div>

                                <div class="small text-muted">
                                    @if($attachment->file_size !== null)
                                        {{ number_format(
                                            $attachment->file_size / 1024,
                                            2
                                        ) }} KB
                                    @endif
                                </div>
                            </div>

                            @if($attachment->file_path)
                                <a href="{{ asset('storage/' . ltrim($attachment->file_path, '/')) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-sm btn-outline-primary">
                                    View File
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            No attachments available.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Deals --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Deals</h5>
                </div>

                <div class="card-body">
                    @forelse($lead->deals as $deal)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="fw-semibold">
                                {{ $deal->name ?? 'Deal' }}
                            </div>

                            <div class="text-muted small">
                                Value:
                                {{ $deal->currency ?? 'INR' }}
                                {{ number_format((float) ($deal->value ?? 0), 2) }}
                            </div>

                            <div class="text-muted small">
                                Status: {{ $deal->status ?? '—' }}
                            </div>

                            @if($deal->expected_close_date)
                                <div class="text-muted small">
                                    Expected Close:
                                    {{ \Carbon\Carbon::parse(
                                        $deal->expected_close_date
                                    )->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No deals available.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-xl-4">

            {{-- Lead Status --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Lead Status</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Status</div>

                        @if($lead->status)
                            <span class="badge rounded-pill"
                                  style="background-color: {{ $lead->status->color ?: '#64748b' }}; color:#fff;">
                                {{ $lead->status->name }}
                            </span>
                        @else
                            <span class="badge bg-secondary">Unassigned</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Source</div>
                        <div class="fw-semibold">
                            {{ $lead->source->name ?? '—' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Pipeline</div>
                        <div class="fw-semibold">
                            {{ $lead->pipeline->name ?? '—' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Pipeline Stage</div>
                        <div class="fw-semibold">
                            {{ $lead->pipelineStage->name ?? '—' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Priority</div>

                        @php
                            $priorityColors = [
                                'low' => 'success',
                                'medium' => 'primary',
                                'high' => 'warning',
                                'urgent' => 'danger',
                            ];
                        @endphp

                        <span class="badge bg-{{ $priorityColors[$lead->priority] ?? 'secondary' }}">
                            {{ ucfirst($lead->priority ?? 'medium') }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Lead Score</div>
                        <div class="fw-semibold">
                            {{ $lead->score ?? 0 }} / 255
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small mb-1">Estimated Value</div>

                        <div class="fw-semibold">
                            @if($lead->estimated_value !== null)
                                {{ $lead->currency ?? 'INR' }}
                                {{ number_format((float) $lead->estimated_value, 2) }}
                            @else
                                —
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- Assignment and Follow-up --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Assignment & Follow-up</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Assigned To</div>
                        <div class="fw-semibold">
                            {{ $lead->assignee->name ?? 'Unassigned' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Next Follow-up</div>

                        <div>
                            @if($lead->next_follow_up_at)
                                {{ \Carbon\Carbon::parse(
                                    $lead->next_follow_up_at
                                )->format('d M Y, h:i A') }}
                            @else
                                Not scheduled
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small mb-1">Last Contacted</div>

                        <div>
                            @if($lead->last_contacted_at)
                                {{ \Carbon\Carbon::parse(
                                    $lead->last_contacted_at
                                )->format('d M Y, h:i A') }}
                            @else
                                Not recorded
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- Send Email to Lead --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Send Email</h5>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-muted small mb-1">Recipient</div>
                        <div class="fw-semibold text-break">
                            {{ $lead->email ?: 'No email address available' }}
                        </div>
                    </div>

                    @if($lead->email)
                        <form method="POST"
                              action="{{ route('admin.leads.send-email', $lead->id) }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email_subject" class="form-label">
                                    Subject
                                </label>
                                <input
                                    type="text"
                                    id="email_subject"
                                    name="subject"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    value="{{ old('subject', 'Following up on your enquiry') }}"
                                    maxlength="255"
                                    required
                                >
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email_message" class="form-label">
                                    Message
                                </label>
                                <textarea
                                    id="email_message"
                                    name="message"
                                    class="form-control @error('message') is-invalid @enderror"
                                    rows="7"
                                    maxlength="10000"
                                    required
                                >{{ old('message', "Hello " . trim(($lead->first_name ?? '') . ' ' . ($lead->last_name ?? '')) . ",\n\nThank you for your interest. We would like to discuss your requirements. Please let us know a convenient time to connect.") }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Send Email
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">
                            Add a valid email address to this lead before sending an email.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Communication Consent --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Communication Consent</h5>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Email consent</span>

                        @if($lead->email_consent)
                            <span class="badge bg-success">Granted</span>
                        @else
                            <span class="badge bg-secondary">Not granted</span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>SMS consent</span>

                        @if($lead->sms_consent)
                            <span class="badge bg-success">Granted</span>
                        @else
                            <span class="badge bg-secondary">Not granted</span>
                        @endif
                    </div>

                    @if($lead->consent_at)
                        <hr>

                        <div class="text-muted small">Consent Date</div>

                        <div>
                            {{ \Carbon\Carbon::parse(
                                $lead->consent_at
                            )->format('d M Y, h:i A') }}
                        </div>
                    @endif

                </div>
            </div>

            {{-- Record Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Record Information</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Created By</div>
                        <div>{{ $lead->creator->name ?? '—' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Updated By</div>
                        <div>{{ $lead->updater->name ?? '—' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Created At</div>

                        <div>
                            @if($lead->created_at)
                                {{ \Carbon\Carbon::parse(
                                    $lead->created_at
                                )->format('d M Y, h:i A') }}
                            @else
                                —
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">Last Updated</div>

                        <div>
                            @if($lead->updated_at)
                                {{ \Carbon\Carbon::parse(
                                    $lead->updated_at
                                )->format('d M Y, h:i A') }}
                            @else
                                —
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small mb-1">Capture Method</div>

                        <div>
                            {{ ucfirst($lead->capture_method ?? 'manual') }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- Danger Zone --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-danger mb-3">Danger Zone</h6>

                    <p class="small text-muted">
                        Deleting this lead will soft-delete the record.
                    </p>

                    <form method="POST"
                          action="{{ url('/admin/leads/'.$lead->id) }}"
                          onsubmit="return confirm('Are you sure you want to delete this lead?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-outline-danger w-100">
                            Delete Lead
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Keep this script directly in the Blade content section so it works
    // even when layouts.admin does not include @stack('scripts').
    function openLeadWhatsApp(button) {
        const phone = (button.getAttribute('data-phone') || '').replace(/\D/g, '');
        const messageField = document.getElementById('whatsappMessage');

        if (!phone) {
            alert('No valid phone number is available for WhatsApp.');
            return;
        }

        if (!messageField) {
            alert('Message field was not found. Please refresh the page.');
            return;
        }

        const message = messageField.value.trim();
        if (!message) {
            alert('Please enter a message before opening WhatsApp.');
            messageField.focus();
            return;
        }

        const whatsappUrl = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(message);
        // Called directly from the button click to avoid popup-blocker issues.
        window.open(whatsappUrl, '_blank');
    }
</script>

@endsection
