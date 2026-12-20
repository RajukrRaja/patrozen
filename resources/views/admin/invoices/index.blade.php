
@extends('layouts.admin')

@section('title', 'All Invoices')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Invoice Management</h2>
            <p class="text-muted mb-0">Manage your invoices and payments.</p>
        </div>
        <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">
            Create Invoice
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Total Invoices</div>
                    <h3>{{ $totalInvoices }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Invoice Value</div>
                    <h3>@forelse($currencyTotals as $totals)<span class="d-block">{{ $totals->currency }} {{ number_format((float) $totals->total_amount, 2) }}</span>@empty 0.00 @endforelse</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Amount Received</div>
                    <h3>@forelse($currencyTotals as $totals)<span class="d-block">{{ $totals->currency }} {{ number_format((float) $totals->total_paid, 2) }}</span>@empty 0.00 @endforelse</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted">Outstanding Amount</div>
                    <h3>@forelse($currencyTotals as $totals)<span class="d-block">{{ $totals->currency }} {{ number_format((float) $totals->total_pending, 2) }}</span>@empty 0.00 @endforelse</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.invoices.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Invoice number, customer..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            @foreach(['draft', 'sent', 'paid', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <input
                            type="date"
                            name="from_date"
                            class="form-control"
                            value="{{ request('from_date') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <input
                            type="date"
                            name="to_date"
                            class="form-control"
                            value="{{ request('to_date') }}"
                        >
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        <a
                            href="{{ route('admin.invoices.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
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
                                    @php
                                        $badgeClass = match($invoice->status) {
                                            'paid' => 'success',
                                            'sent' => 'primary',
                                            'cancelled' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $badgeClass }}">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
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
                                                onsubmit="return confirm('Send invoice email to {{ $invoice->customer_email }}?')"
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
                                <td colspan="9" class="text-center py-4">
                                    No invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
