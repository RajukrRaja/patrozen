@extends('layouts.admin')

@section('content')

<div class="crm-leads-workspace">


    <header class="crm-data-heading">

        <div>

            <h1>Leads <span class="crm-data-count">{{ number_format($leads->total()) }}</span></h1>


        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">

            <div class="dropdown">

                <button class="btn btn-outline-secondary dropdown-toggle" type="button"

                        id="leadToolsDropdown" data-bs-toggle="dropdown" aria-expanded="false">

                    Lead Tools

                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="leadToolsDropdown">

                    <li>

                        <a class="dropdown-item" href="{{ route('admin.leads.export-csv', request()->query()) }}">

                            Export CSV

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item" href="{{ route('admin.leads.download-csv-template') }}">

                            Download CSV Template

                        </a>

                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>

                        <a class="dropdown-item" href="{{ route('admin.leads.upcoming-follow-ups') }}">

                            Upcoming Follow-ups

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item" href="{{ route('admin.leads.overdue-follow-ups') }}">

                            Overdue Follow-ups

                        </a>

                    </li>

                    <li><a class="dropdown-item" href="{{ route('admin.leads.stats') }}">Lead statistics</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.leads.duplicate-check') }}">Duplicate checker</a></li>
                </ul>

            </div>

            <a href="{{ url('/admin/leads/create') }}" class="btn btn-primary px-3">

                <span class="me-1">+</span> Add New Lead

            </a>

        </div>

    </header>


    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    @if(session('csv_import_errors'))

        <div class="alert alert-warning alert-dismissible fade show" role="alert">

            <strong>CSV import warnings</strong>

            <ul class="mb-0 mt-2">

                @foreach(session('csv_import_errors') as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>

    @endif

    <details class="crm-import-panel" @if($errors->has('csv_file')) open @endif>
        <summary class="crm-data-button"><i class="bi bi-upload" aria-hidden="true"></i> Import CSV</summary>
        <form action="{{ route('admin.leads.import-csv') }}" method="POST" enctype="multipart/form-data" class="crm-import-form">
            @csrf
            <label for="csv_file" class="crm-sr-only">CSV file</label>
            <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv,.txt,text/csv" required>
            <button type="submit" class="ws-btn">Import</button>
            <a class="crm-data-clear" href="{{ route('admin.leads.download-csv-template') }}">Download template</a>
        </form>
    </details>
    <section class="crm-dataset" data-crm-dataset="leads" data-grid-native-selection>
        <div class="crm-data-toolbar">
            <form id="lead-filter-form" method="GET" action="{{ route('admin.leads.index') }}" class="crm-data-filter">
            @include('partials.workspace-sort-inputs')
                <div class="crm-data-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="search" id="lead-search" value="{{ request('search') }}" aria-label="Search leads" placeholder="Name, email, phone or company"></div>
                <select name="status_id" id="status-filter" aria-label="Lead status">
                    <option value="">All statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" @selected((string) request('status_id') === (string) $status->id)>{{ $status->name }}</option>
                    @endforeach
                </select>
                <select name="city" id="city-filter" aria-label="City">
                    <option value="">All cities</option>
                    @foreach($cities as $cityOption)
                        <option value="{{ $cityOption }}" @selected(request('city') === $cityOption)>{{ $cityOption }}</option>
                    @endforeach
                </select>
                @foreach(['source_id','state','industry','contact_filter','follow_up_filter','priority','date_filter','date_from','date_to'] as $filter)
                    @if(request()->filled($filter) && is_scalar(request($filter)))
                        <input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
                    @endif
                @endforeach
                <button type="submit" class="crm-data-button">Apply</button>
                @if(request()->except('page'))
                    <a href="{{ route('admin.leads.index') }}" class="crm-data-clear">Clear</a>
                @endif
            </form>
            <select id="lead-page-size" name="per_page" form="lead-filter-form" aria-label="Rows per page">
                @foreach([25,100,200,500] as $size)
                    <option value="{{ $size }}" @selected((int) $leads->perPage() === $size)>{{ $size }} rows</option>
                @endforeach
            </select>
            @include('partials.crm-data-tools')
        </div>
        @if(request()->hasAny(['source_id','state','industry','contact_filter','follow_up_filter','priority','date_filter','date_from','date_to']))
            <div class="crm-data-active">Additional URL filters are active. <a href="{{ route('admin.leads.index') }}">Clear all</a></div>
        @endif
        @if(request()->filled('search') && is_string(request('search')))
            <div class="crm-data-active"><a href="{{ route('admin.leads.duplicate-check', ['search' => request('search')]) }}">Check duplicates by email or phone</a></div>
        @endif
    <form id="bulk-leads-form" method="POST" action="{{ route('admin.leads.bulk-assign') }}">

        @csrf

        <details class="crm-lead-bulk" data-lead-bulk>
            <summary class="crm-data-button"><i class="bi bi-check2-square" aria-hidden="true"></i> Bulk actions <span data-lead-count></span></summary>
            <div class="crm-lead-bulk-panel">
                <div class="row g-3 align-items-end">

                    <div class="col-xl-3 col-md-6">

                        <label for="bulk-assigned-to" class="form-label small fw-semibold">Assign to user ID</label>

                        <input type="number" min="1" name="assigned_to" id="bulk-assigned-to"

                               class="form-control" placeholder="Enter user ID">

                    </div>

                    <div class="col-xl-3 col-md-6">

                        <label for="bulk-status" class="form-label small fw-semibold">New status</label>

                        <select name="status_id" id="bulk-status" class="form-select">

                            <option value="">Select status</option>

                            @foreach($statuses as $status)

                                <option value="{{ $status->id }}">{{ $status->name }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-xl-3 col-md-6">

                        <label for="bulk-priority" class="form-label small fw-semibold">New priority</label>

                        <select name="priority" id="bulk-priority" class="form-select">

                            <option value="">Select priority</option>

                            @foreach(['low', 'medium', 'high', 'urgent'] as $priority)

                                <option value="{{ $priority }}">{{ ucfirst($priority) }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-xl-3 col-md-6">

                        <label class="form-label small fw-semibold d-block">Run action</label>

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-primary btn-sm"

                                    formaction="{{ route('admin.leads.bulk-assign') }}"

                                    onclick="return confirm('Assign selected leads to this user?');">

                                Assign

                            </button>

                            <button type="submit" class="btn btn-success btn-sm"

                                    formaction="{{ route('admin.leads.bulk-update-status') }}"

                                    onclick="return confirm('Update status for selected leads?');">

                                Set Status

                            </button>

                            <button type="submit" class="btn btn-warning btn-sm"

                                    formaction="{{ route('admin.leads.bulk-update-priority') }}"

                                    onclick="return confirm('Update priority for selected leads?');">

                                Set Priority

                            </button>

                            <button type="submit" class="btn btn-outline-danger btn-sm"

                                    formaction="{{ route('admin.leads.bulk-delete') }}"

                                    onclick="return confirm('Permanently delete the selected leads?');">

                                Delete

                            </button>

                        </div>

                    </div>

                </div>

            </div>
        </details>
    </form>
    <div class="crm-data-scroll ws-table" aria-label="Leads table">
                    <table class="crm-data-table" data-grid-table>

                        <thead class="table-light">

                            <tr>

                                <th class="crm-data-check" data-grid-selection-column>

                                    <input type="checkbox" id="select-all-leads" class="form-check-input" aria-label="Select all leads on this page">

                                </th>

                                @include('partials.workspace-sort-heading', ['label' => 'Lead', 'sortKey' => 'name', 'fixed' => true])

                                @include('partials.workspace-sort-heading', ['label' => 'Company', 'sortKey' => 'company'])

                                <th>Contact</th>

                                <th>Status</th>

                                <th>Source</th>

                                @include('partials.workspace-sort-heading', ['label' => 'Priority', 'sortKey' => 'priority'])

                                @include('partials.workspace-sort-heading', ['label' => 'Value', 'sortKey' => 'value'])

                                <th>Assigned To</th>

                                @include('partials.workspace-sort-heading', ['label' => 'Follow-up', 'sortKey' => 'followup'])

                                <th data-grid-action>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($leads as $lead)

                                <tr>

                                    <td class="crm-data-check">

                                        <input

                                            type="checkbox"

                                            name="lead_ids[]" form="bulk-leads-form"

                                            value="{{ $lead->id }}"

                                            class="form-check-input lead-row-checkbox"

                                            aria-label="Select lead {{ $lead->id }}"

                                        >

                                    </td>

                                    <td>

                                        <a href="{{ route('admin.leads.show', $lead->id) }}" class="fw-semibold text-decoration-none">

                                            {{ $lead->first_name }} {{ $lead->last_name }}

                                        </a>

                                        <div class="small text-muted">{{ $lead->email ?: '#'.$lead->id }}</div>

                                    </td>

                                    <td>{{ $lead->company_name ?: '—' }}</td>

                                    <td>

                                        <div>{{ $lead->email ?: '—' }}</div>

                                        <div class="small text-muted">{{ $lead->phone ?: '' }}</div>

                                    </td>

                                    <td>

                                        @if($lead->status)

                                            <span class="badge rounded-pill"

                                                  style="background-color: {{ $lead->status->color ?: '#64748b' }}; color: #fff;">

                                                {{ $lead->status->name }}

                                            </span>

                                        @else

                                            <span class="badge bg-secondary">Unassigned</span>

                                        @endif

                                    </td>

                                    <td>{{ $lead->source->name ?? '—' }}</td>

                                    <td>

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

                                    </td>

                                    <td>

                                        @if($lead->estimated_value !== null)

                                            {{ $lead->currency ?? 'INR' }} {{ number_format((float) $lead->estimated_value, 2) }}

                                        @else

                                            —

                                        @endif

                                    </td>

                                    <td>{{ $lead->assignee->name ?? '—' }}</td>

                                    <td>

                                        @if($lead->next_follow_up_at)

                                            <span class="{{ \Illuminate\Support\Carbon::parse($lead->next_follow_up_at)->isPast() ? 'text-danger' : 'text-muted' }}">

                                                {{ \Illuminate\Support\Carbon::parse($lead->next_follow_up_at)->format('d M Y, h:i A') }}

                                            </span>

                                        @else

                                            —

                                        @endif

                                    </td>

                                    <td class="text-end pe-3">

                                        <div class="crm-data-row-actions" data-grid-action-menu>

                                            <a href="{{ route('admin.leads.show', $lead->id) }}"

                                               class="btn btn-sm btn-outline-info">View</a>

                                            <a href="{{ route('admin.leads.edit', $lead->id) }}"

                                               class="btn btn-sm btn-outline-primary">Edit</a>

@if($lead->phone)
    @php
        $whatsappPhone = preg_replace('/\D+/', '', (string) $lead->phone);

        if (strlen($whatsappPhone) === 10) {
            $whatsappPhone = '91' . $whatsappPhone;
        } elseif (
            strlen($whatsappPhone) === 11 &&
            str_starts_with($whatsappPhone, '0')
        ) {
            $whatsappPhone = '91' . substr($whatsappPhone, 1);
        }

        $whatsappName = trim(
            ($lead->first_name ?? '') . ' ' .
            ($lead->last_name ?? '')
        );

        $recipientName = $lead->company_name
            ?: ($whatsappName ?: 'Business Team');

        $whatsappMessage = "Dear {$recipientName},\n\n"
            . "Greetings from Panatomics.\n\n"
            . "We are a web and software development agency based in Laxmi Nagar, New Delhi, helping businesses build a strong digital presence through tailored technology solutions.\n\n"
            . "Our services include:\n"
            . "- Website Design & Development\n"
            . "- Shopify & E-commerce Development\n"
            . "- Custom Software & Web Applications\n"
            . "- Mobile Application Development\n"
            . "- SEO & Digital Marketing\n\n"
            . "We would appreciate the opportunity to understand your business requirements and explore how our services could support your digital growth and business objectives.\n\n"
            . "Would you be available for a brief introductory conversation at a time convenient for you?\n\n"
            . "Thank you for your time and consideration. We look forward to connecting with you.\n\n"
            . "Kind regards,\n"
            . "Team Panatomics\n"
            . "Laxmi Nagar, New Delhi";

    @endphp

    @if($whatsappPhone)
        <button
            type="button"
            class="btn btn-sm btn-outline-success"
            data-phone="{{ $whatsappPhone }}"
            data-message="{{ $whatsappMessage }}"
            onclick="sendLeadWhatsApp(this)"
        >
            <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>
            Send on WhatsApp
        </button>
    @endif
@endif



<form method="POST"

                                                  action="{{ route('admin.leads.mark-contacted', $lead->id) }}"

                                                  onsubmit="return confirm('Mark this lead as contacted?');">

                                                @csrf

                                                <button type="submit" class="btn btn-sm btn-outline-success">Contacted</button>

                                            </form>

                                            <form method="POST"

                                                  action="{{ route('admin.leads.destroy', $lead->id) }}"

                                                  onsubmit="return confirm('Are you sure you want to delete this lead?');">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="11" class="text-center py-5">

                                        <h5 class="text-muted">No leads found</h5>

                                        <p class="text-muted mb-3">Create your first lead or change your search filters.</p>

                                        <a href="{{ route('admin.leads.create') }}" class="btn btn-primary">Add New Lead</a>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>
    </div>
    @include('partials.crm-data-footer', ['records' => $leads])
    </section>
</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('lead-page-size')?.addEventListener('change', function () { this.form.requestSubmit(); });

    const selectAll = document.getElementById('select-all-leads');

    const rowCheckboxes = document.querySelectorAll('.lead-row-checkbox');

    if (selectAll) {

        selectAll.addEventListener('change', function () {

            rowCheckboxes.forEach(function (checkbox) {

                checkbox.checked = selectAll.checked;

            });

        });

    }

    rowCheckboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            if (!selectAll) return;

            selectAll.checked = rowCheckboxes.length > 0 &&

                Array.from(rowCheckboxes).every(function (item) { return item.checked; });

        });

    });

    const bulkForm = document.getElementById('bulk-leads-form');

    if (bulkForm) {

        bulkForm.addEventListener('submit', function (event) {

            const selected = document.querySelectorAll('.lead-row-checkbox:checked');

            if (selected.length === 0) {

                event.preventDefault();

                alert('Please select at least one lead.');

                return;

            }

            const submitter = event.submitter;

            if (!submitter) return;

            const action = submitter.getAttribute('formaction') || bulkForm.getAttribute('action');

            if (!action.includes('bulk-delete')) {
                bulkForm.querySelector('[data-bulk-delete-method]')?.remove();
            }

            if (action.includes('bulk-delete')) {

                // The supplied route uses DELETE; Laravel accepts POST + \\_method=DELETE.

                let methodOverride = bulkForm.querySelector('input[name="\\_method"][data-bulk-delete-method]');

                if (!methodOverride) {

                    methodOverride = document.createElement('input');

                    methodOverride.type = 'hidden';

                    methodOverride.name = '\\_method';

                    methodOverride.value = 'DELETE';

                    methodOverride.setAttribute('data-bulk-delete-method', '1');

                    bulkForm.appendChild(methodOverride);

                }

            }

            if (action.includes('bulk-assign')) {

                const assignedTo = document.getElementById('bulk-assigned-to').value;

                if (!assignedTo) {

                    event.preventDefault();

                    alert('Please enter a user ID to assign selected leads.');

                }

            } else if (action.includes('bulk-update-status')) {

                if (!document.getElementById('bulk-status').value) {

                    event.preventDefault();

                    alert('Please select a status.');

                }

            } else if (action.includes('bulk-update-priority')) {

                if (!document.getElementById('bulk-priority').value) {

                    event.preventDefault();

                    alert('Please select a priority.');

                }

            }

        });

    }

});

function sendLeadWhatsApp(button) {
    const phone = (button.getAttribute('data-phone') || '').replace(/\D/g, '');
    const message = button.getAttribute('data-message') || '';

    if (!phone) {
        alert('No valid phone number is available for WhatsApp.');
        return;
    }

    const url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(message);
    window.open(url, '_blank', 'noopener,noreferrer');
}

</script>

@endsection
