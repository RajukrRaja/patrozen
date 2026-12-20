

@extends('layouts.admin')

@section('title', 'Edit Invoice')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2>Edit Invoice {{ $invoice->invoice_number }}</h2>
    </div>

    <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.invoices.partials.form')
    </form>
</div>
@endsection
