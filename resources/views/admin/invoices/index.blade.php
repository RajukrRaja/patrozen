@extends('layouts.admin')
@section('title', 'Invoices')
@section('content')
<header class="crm-data-heading">
    <h1>Invoices <span class="crm-data-count">{{ number_format($invoices->total()) }}</span></h1>
    <a href="{{ route('admin.invoices.create') }}" class="ws-btn"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add invoice</a>
</header>
<div class="crm-data-summary">
    <div><span>Total invoices</span><strong>{{ number_format($totalInvoices) }}</strong></div>
    @foreach(['total_amount' => 'Invoice value', 'total_paid' => 'Received', 'total_pending' => 'Outstanding'] as $field => $label)
        <div><span>{{ $label }}</span><strong>@forelse($currencyTotals as $totals)<span>{{ $totals->currency }} {{ number_format((float) $totals->{$field}, 2) }}</span>@empty 0.00 @endforelse</strong></div>
    @endforeach
</div>
<section class="crm-dataset" data-crm-dataset="invoices">
    <div class="crm-data-toolbar">
        <form method="GET" action="{{ route('admin.invoices.index') }}" class="crm-data-filter">
            @include('partials.workspace-sort-inputs')
            <div class="crm-data-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="search" value="{{ request('search') }}" placeholder="Invoice or customer…" aria-label="Search invoices"></div>
            <select name="status" aria-label="Invoice status">
                <option value="">All statuses</option>
                @foreach(['draft','sent','paid','cancelled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            @foreach(['from_date','to_date'] as $dateField)
                @if(request()->filled($dateField))<input type="hidden" name="{{ $dateField }}" value="{{ request($dateField) }}">@endif
            @endforeach
            <button type="submit" class="crm-data-button">Apply</button>
            @if(request()->hasAny(['search','status','from_date','to_date']))
                <a href="{{ route('admin.invoices.index') }}" class="crm-data-clear">Clear</a>
            @endif
        </form>
        @include('partials.crm-data-tools')
    </div>
    @if(request()->filled('from_date') || request()->filled('to_date'))<div class="crm-data-active">Date: {{ request('from_date') ?: 'Any' }} – {{ request('to_date') ?: 'Any' }}</div>@endif
    <div class="crm-data-scroll ws-table" aria-label="Invoices table">
                <table class="crm-data-table" data-grid-table>
                    <thead>
                        <tr>
                            @include('partials.workspace-sort-heading', ['label' => 'Invoice', 'sortKey' => 'number', 'fixed' => true])
                            @include('partials.workspace-sort-heading', ['label' => 'Customer', 'sortKey' => 'customer'])
                            @include('partials.workspace-sort-heading', ['label' => 'Issue Date', 'sortKey' => 'issue'])
                            @include('partials.workspace-sort-heading', ['label' => 'Due Date', 'sortKey' => 'due'])
                            @include('partials.workspace-sort-heading', ['label' => 'Total', 'sortKey' => 'total'])
                            @include('partials.workspace-sort-heading', ['label' => 'Paid', 'sortKey' => 'paid'])
                            @include('partials.workspace-sort-heading', ['label' => 'Balance', 'sortKey' => 'balance'])
                            @include('partials.workspace-sort-heading', ['label' => 'Status', 'sortKey' => 'status'])
                            <th scope="col" data-grid-action>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.invoices.show', $invoice) }}">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </td>

                                <td>
                                    <div>{{ $invoice->customer_name }}</div>
                                    <small class="text-muted">
                                        {{ $invoice->customer_email }}
                                    </small>
                                </td>

                                <td>{{ $invoice->issue_date?->format('d M Y') }}</td>
                                <td>{{ $invoice->due_date?->format('d M Y') }}</td>

                                <td>
                                    {{ $invoice->currency }}
                                    {{ number_format((float) $invoice->total, 2) }}
                                </td>

                                <td>
                                    {{ $invoice->currency }}
                                    {{ number_format((float) $invoice->amount_paid, 2) }}
                                </td>

                                <td>
                                    {{ $invoice->currency }}
                                    {{ number_format((float) $invoice->balance_due, 2) }}
                                </td>

                                <td>
                                    <span class="crm-data-status" data-state="{{ $invoice->status }}">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="crm-data-row-actions" data-grid-action-menu>
                                        <a
                                            href="{{ route('admin.invoices.show', $invoice) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            View
                                        </a>

                                        @if(!in_array($invoice->status, ['paid', 'cancelled'], true))
                                            <a
                                                href="{{ route('admin.invoices.edit', $invoice) }}"
                                                class="btn btn-sm btn-outline-secondary"
                                            >
                                                Edit
                                            </a>
                                        @endif

                                        @if(
                                            in_array($invoice->status, ['draft', 'sent'], true)
                                            && (float) $invoice->balance_due > 0
                                            && $invoice->customer_email
                                        )
                                            <form
                                                method="POST"
                                                action="{{ route('admin.invoices.send-email', $invoice) }}"
                                                onsubmit="return confirm('Send invoice email to this customer?')"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-success"
                                                >
                                                    Send Email
                                                </button>
                                            </form>
                                        @endif

                                        @if($invoice->status === 'draft')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.invoices.mark-sent', $invoice) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-info"
                                                    onclick="return confirm('Mark this invoice as sent without sending an email?')"
                                                >
                                                    Mark Sent
                                                </button>
                                            </form>
                                        @endif

                                        @if($invoice->status === 'sent' && (float) $invoice->balance_due > 0)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.invoices.mark-paid', $invoice) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('Confirm that full payment has been received?')"
                                                >
                                                    Mark Paid
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="crm-data-empty">
                                    No invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
    </div>
    @include('partials.crm-data-footer', ['records' => $invoices])
</section>
@endsection
