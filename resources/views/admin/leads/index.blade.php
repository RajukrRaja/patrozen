@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h2 class="mb-1">Lead Management</h2>

            <p class="text-muted mb-0">Manage leads, bulk actions, imports, exports and follow-ups.</p>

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

                </ul>

            </div>

            <a href="{{ url('/admin/leads/create') }}" class="btn btn-primary px-3">

                <span class="me-1">+</span> Add New Lead

            </a>

        </div>

    </div>

    {{-- Flash messages --}}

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

    {{-- CSV Import --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>

                    <h5 class="mb-1">Import Leads</h5>

                    <p class="text-muted small mb-0">Upload a CSV file to add multiple leads in one step.</p>

                </div>

                <a href="{{ route('admin.leads.download-csv-template') }}" class="btn btn-sm btn-outline-secondary">

                    Download Template

                </a>

            </div>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.leads.import-csv') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="row g-3 align-items-end">

                    <div class="col-lg-9">

                        <label for="csv_file" class="form-label fw-semibold">CSV file</label>

                        <input

                            type="file"

                            name="csv_file"

                            id="csv_file"

                            class="form-control"

                            accept=".csv,.txt,text/csv"

                            required

                        >

                        <div class="form-text">

                            Use the template to see supported column headers. Existing duplicate emails may be skipped.

                        </div>

                        @error('csv_file')

                            <div class="text-danger small mt-1">{{ $message }}</div>

                        @enderror

                    </div>

                    <div class="col-lg-3">

                        <button type="submit" class="btn btn-primary w-100">

                            Import CSV

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">

        <div class="text-muted small">

            <span class="fw-semibold text-dark">{{ $leads->total() }}</span> leads found

            <span class="mx-2">·</span>

            Showing {{ $leads->count() }} on this page

        </div>

        <div class="text-muted small">Page {{ $leads->currentPage() }} of {{ $leads->lastPage() }}</div>

    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <div class="text-muted small">Use filters below to find businesses by location, category, contact status or follow-up.</div>
        <div class="d-flex align-items-center gap-2">
            <label for="lead-page-size" class="form-label small mb-0 fw-semibold">Show</label>
            <select id="lead-page-size" name="per_page" form="lead-filter-form" class="form-select form-select-sm" style="width:auto; min-width:140px;">
                <option value="25" @selected((string) request('per_page', '25') === '25')>25 leads</option>
                <option value="100" @selected((string) request('per_page') === '100')>100 leads</option>
                <option value="200" @selected((string) request('per_page') === '200')>200 leads</option>
                <option value="500" @selected(in_array((string) request('per_page'), ['500', 'all'], true))>500 leads</option>
            </select>
        </div>
    </div>

    {{-- Filters --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-1">Find the right leads</h5>
            <p class="small text-muted mb-0">Search by city, state, business category, sales status, priority and follow-up.</p>
        </div>

        <div class="card-body">

            <form id="lead-filter-form" method="GET" action="{{ route('admin.leads.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-4 col-md-6">

                        <label for="lead-search" class="form-label">Search Leads</label>

                        <input

                            type="text"

                            name="search"

                            id="lead-search"

                            class="form-control"

                            value="{{ request('search') }}"

                            placeholder="Name, email, phone or company"

                        >

                    </div>

                    <div class="col-lg-2 col-md-6">

                        <label for="status-filter" class="form-label">Status</label>

                        <select name="status_id" id="status-filter" class="form-select">

                            <option value="">All statuses</option>

                            @foreach($statuses as $status)

                                <option value="{{ $status->id }}" @selected((string) request('status_id') === (string) $status->id)>

                                    {{ $status->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-2 col-md-6">

                        <label for="source-filter" class="form-label">Source</label>

                        <select name="source_id" id="source-filter" class="form-select">

                            <option value="">All sources</option>

                            @foreach($sources as $source)

                                <option value="{{ $source->id }}" @selected((string) request('source_id') === (string) $source->id)>

                                    {{ $source->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-2 col-md-6">

                        <label for="city-filter" class="form-label">City</label>
                        <select name="city" id="city-filter" class="form-select">
                            <option value="">All cities</option>
                            @foreach($cities as $cityOption)
                                <option value="{{ $cityOption }}" @selected(request('city') === $cityOption)>{{ $cityOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="state-filter" class="form-label">State</label>
                        <select name="state" id="state-filter" class="form-select">
                            <option value="">All states</option>
                            @foreach($states as $stateOption)
                                <option value="{{ $stateOption }}" @selected(request('state') === $stateOption)>{{ $stateOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="industry-filter" class="form-label">Business category / industry</label>
                        <select name="industry" id="industry-filter" class="form-select">
                            <option value="">All categories</option>
                            @foreach($industries as $industryOption)
                                <option value="{{ $industryOption }}" @selected(request('industry') === $industryOption)>{{ $industryOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="contact-filter" class="form-label">Contact status</label>
                        <select name="contact_filter" id="contact-filter" class="form-select">
                            <option value="">All leads</option>
                            <option value="not_contacted" @selected(request('contact_filter') === 'not_contacted')>Not contacted yet</option>
                            <option value="contacted" @selected(request('contact_filter') === 'contacted')>Contacted</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="follow-up-filter" class="form-label">Follow-up</label>
                        <select name="follow_up_filter" id="follow-up-filter" class="form-select">
                            <option value="">All follow-ups</option>
                            <option value="overdue" @selected(request('follow_up_filter') === 'overdue')>Overdue follow-up</option>
                            <option value="today" @selected(request('follow_up_filter') === 'today')>Due today</option>
                            <option value="upcoming" @selected(request('follow_up_filter') === 'upcoming')>Upcoming follow-up</option>
                            <option value="none" @selected(request('follow_up_filter') === 'none')>No follow-up scheduled</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="priority-filter" class="form-label">Priority</label>

                        <select name="priority" id="priority-filter" class="form-select">

                            <option value="">All priorities</option>

                            @foreach(['low', 'medium', 'high', 'urgent'] as $priority)

                                <option value="{{ $priority }}" @selected(request('priority') === $priority)>

                                    {{ ucfirst($priority) }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-2 col-md-6">

                        <label for="date-filter" class="form-label">Created date</label>

                        <select name="date_filter" id="date-filter" class="form-select">

                            <option value="" @selected(request('date_filter') === '')>Any time</option>

                            <option value="today" @selected(request('date_filter') === 'today')>Today</option>

                            <option value="weekly" @selected(request('date_filter') === 'weekly')>This week</option>

                            <option value="monthly" @selected(request('date_filter') === 'monthly')>This month</option>

                            <option value="custom" @selected(request('date_filter') === 'custom')>Custom date</option>

                        </select>

                    </div>

                    <div class="col-lg-2 col-md-6 custom-date-field d-none">

                        <label for="date-from" class="form-label">From</label>

                        <input type="date" name="date_from" id="date-from" class="form-control" value="{{ request('date_from') }}">

                    </div>

                    <div class="col-lg-2 col-md-6 custom-date-field d-none">

                        <label for="date-to" class="form-label">To</label>

                        <input type="date" name="date_to" id="date-to" class="form-control" value="{{ request('date_to') }}">

                    </div>

                    <div class="col-lg-2 d-flex gap-2">

                        <button type="submit" class="btn btn-primary ">Apply filters</button>

                        <a href="{{ route('admin.leads.index') }}" class="btn btn-outline-secondary">Reset</a>

                    </div>

                </div>

            </form>

            @if(request()->filled('search'))

                <div class="mt-3">

                    <a href="{{ route('admin.leads.duplicate-check', ['search' => request('search')]) }}"

                       class="btn btn-sm btn-outline-warning">

                        Check Duplicates for Search

                    </a>

                </div>

            @endif

        </div>

    </div>

    {{-- Bulk actions and lead table --}}

    <form id="bulk-leads-form" method="POST" action="{{ route('admin.leads.bulk-assign') }}">

        @csrf

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <h5 class="mb-0">All Leads</h5>

                    <span class="small text-muted">Select rows below to perform bulk actions.</span>

                </div>

            </div>

            <div class="card-body border-bottom bg-light">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                    <div>

                        <h6 class="mb-1">Bulk Actions</h6>

                        <p class="text-muted small mb-0">Select leads from the table, choose a value, then run an action.</p>

                    </div>

                    <span class="badge bg-white text-secondary border">Selected rows only</span>

                </div>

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

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th class="ps-3">

                                    <input type="checkbox" id="select-all-leads" class="form-check-input" aria-label="Select all leads on this page">

                                </th>

                                <th>Lead</th>

                                <th>Company</th>

                                <th>Contact</th>

                                <th>Status</th>

                                <th>Source</th>

                                <th>Priority</th>

                                <th>Value</th>

                                <th>Assigned To</th>

                                <th>Follow-up</th>

                                <th class="text-end pe-3">Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($leads as $lead)

                                <tr>

                                    <td class="ps-3">

                                        <input

                                            type="checkbox"

                                            name="lead_ids[]"

                                            value="{{ $lead->id }}"

                                            class="form-check-input lead-row-checkbox"

                                            aria-label="Select lead {{ $lead->id }}"

                                        >

                                    </td>

                                    <td>

                                        <a href="{{ route('admin.leads.show', $lead->id) }}" class="fw-semibold text-decoration-none">

                                            {{ $lead->first_name }} {{ $lead->last_name }}

                                        </a>

                                        <div class="small text-muted">#{{ $lead->id }}</div>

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

                                        <div class="d-inline-flex flex-wrap justify-content-end gap-1">

                                            <a href="{{ route('admin.leads.show', $lead->id) }}"

                                               class="btn btn-sm btn-outline-info">View</a>

                                            <a href="{{ route('admin.leads.edit', $lead->id) }}"

                                               class="btn btn-sm btn-outline-primary">Edit</a>

@if($lead->phone)
    @php
        // Normalize phone number for WhatsApp
        $whatsappPhone = preg_replace('/\D+/', '', (string) $lead->phone);

        // Convert common Indian phone formats to international format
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

<script>
    function sendLeadWhatsApp(button) {
        const phone = (button.dataset.phone || '').replace(/\D/g, '');
        const message = button.dataset.message || '';

        if (!phone) {
            alert('A valid phone number is not available.');
            return;
        }

        if (!message.trim()) {
            alert('WhatsApp message is empty.');
            return;
        }

        const whatsappUrl =
            'https://wa.me/' + phone +
            '?text=' + encodeURIComponent(message);

        window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
    }
</script>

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

            </div>

            @if($leads->hasPages())

                <div class="card-footer bg-white">

                    {{ $leads->links() }}

                </div>

            @endif

        </div>

    </form>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const dateFilter = document.getElementById('date-filter');

    const customDateFields = document.querySelectorAll('.custom-date-field');

    const toggleCustomDateFields = function () {

        const isCustom = dateFilter && dateFilter.value === 'custom';

        customDateFields.forEach(function (field) {

            field.classList.toggle('d-none', !isCustom);

        });

    };

    if (dateFilter) {

        dateFilter.addEventListener('change', toggleCustomDateFields);

        toggleCustomDateFields();

    }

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
