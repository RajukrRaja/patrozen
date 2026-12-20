
@php
    $editing = isset($invoice);
    $existingItems = old('items');

    if ($existingItems === null) {
        $existingItems = $editing
            ? $invoice->items->map(fn ($item) => [
                'description' => $item->description,
                'sku' => $item->sku,
                'quantity' => (int) $item->quantity,
                'unit_price' => $item->unit_price,
                'discount_amount' => $item->discount_amount,
                'tax_rate' => $item->tax_rate,
            ])->toArray()
            : [[
                'description' => '',
                'sku' => '',
                'quantity' => 1,
                'unit_price' => 0,
                'discount_amount' => 0,
                'tax_rate' => 0,
            ]];
    }
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Customer Details</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Customer Name *</label>
                <input type="text" name="customer_name" class="form-control"
                       value="{{ old('customer_name', $invoice->customer_name ?? '') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Customer Email</label>
                <input type="email" name="customer_email" class="form-control"
                       value="{{ old('customer_email', $invoice->customer_email ?? '') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Customer Phone</label>
                <input type="text" name="customer_phone" class="form-control"
                       value="{{ old('customer_phone', $invoice->customer_phone ?? '') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Currency</label>
                <select name="currency" class="form-select">
                    @foreach(['INR', 'USD', 'EUR', 'GBP'] as $currency)
                        <option value="{{ $currency }}"
                            @selected(old('currency', $invoice->currency ?? 'INR') === $currency)>
                            {{ $currency }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Customer Address</label>
                <textarea name="customer_address" class="form-control" rows="3">{{ old('customer_address', $invoice->customer_address ?? '') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Issue Date *</label>
                <input type="date" name="issue_date" class="form-control"
                       value="{{ old('issue_date', isset($invoice) ? $invoice->issue_date?->format('Y-m-d') : now()->format('Y-m-d')) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Due Date *</label>
                <input type="date" name="due_date" class="form-control"
                       value="{{ old('due_date', isset($invoice) ? $invoice->due_date?->format('Y-m-d') : now()->addDays(7)->format('Y-m-d')) }}"
                       required>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Invoice Items</h5>
        <button type="button" class="btn btn-sm btn-outline-primary" id="add-item">
            Add Item
        </button>
    </div>

    <div class="card-body">
        <div id="invoice-items">
            @foreach($existingItems as $index => $item)
                <div class="invoice-item border rounded p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Description *</label>
                            <input name="items[{{ $index }}][description]" class="form-control"
                                   value="{{ $item['description'] ?? '' }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">SKU</label>
                            <input name="items[{{ $index }}][sku]" class="form-control"
                                   value="{{ $item['sku'] ?? '' }}">
                        </div>

                        <div class="col-md-1">
                            <label class="form-label">Qty *</label>
                            <input type="number" step="1" min="1" max="1000000"
                                   name="items[{{ $index }}][quantity]" class="form-control"
                                   value="{{ $item['quantity'] ?? 1 }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Unit Price *</label>
                            <input type="number" step="0.01" min="0"
                                   name="items[{{ $index }}][unit_price]" class="form-control"
                                   value="{{ $item['unit_price'] ?? 0 }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Discount</label>
                            <input type="number" step="0.01" min="0"
                                   name="items[{{ $index }}][discount_amount]" class="form-control"
                                   value="{{ $item['discount_amount'] ?? 0 }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Tax (%)</label>
                            <input type="number" step="0.01" min="0" max="100"
                                   name="items[{{ $index }}][tax_rate]" class="form-control"
                                   value="{{ $item['tax_rate'] ?? 0 }}">
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-danger remove-item">
                                Remove Item
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-muted small">
            Subtotal, discount, tax and total are calculated by the server.
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Additional Information</h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $invoice->notes ?? '') }}</textarea>
        </div>

        <div>
            <label class="form-label">Terms & Conditions</label>
            <textarea name="terms" class="form-control" rows="3">{{ old('terms', $invoice->terms ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mb-4">
    <button type="submit" class="btn btn-primary">
        {{ $editing ? 'Update Invoice' : 'Create Invoice' }}
    </button>

    <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary">
        Cancel
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('invoice-items');
    const addButton = document.getElementById('add-item');
    let nextIndex = {{ count($existingItems) }};

    addButton.addEventListener('click', function () {
        const index = nextIndex++;

        const html = `
            <div class="invoice-item border rounded p-3 mb-3">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Description *</label>
                        <input name="items[${index}][description]" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">SKU</label>
                        <input name="items[${index}][sku]" class="form-control">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Qty *</label>
                        <input type="number" step="1" min="1" max="1000000"
                            name="items[${index}][quantity]" class="form-control"
                            value="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Unit Price *</label>
                        <input type="number" step="0.01" min="0"
                            name="items[${index}][unit_price]" class="form-control"
                            value="0" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Discount</label>
                        <input type="number" step="0.01" min="0"
                            name="items[${index}][discount_amount]" class="form-control"
                            value="0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tax (%)</label>
                        <input type="number" step="0.01" min="0" max="100"
                            name="items[${index}][tax_rate]" class="form-control"
                            value="0">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-danger remove-item">
                            Remove Item
                        </button>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
    });

    container.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-item');

        if (!button) return;

        const rows = container.querySelectorAll('.invoice-item');

        if (rows.length <= 1) {
            alert('At least one invoice item is required.');
            return;
        }

        button.closest('.invoice-item').remove();
    });
});
</script>
