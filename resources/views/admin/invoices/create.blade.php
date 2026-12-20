
@extends('layouts.admin')

@section('title', 'Create Invoice')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2>Create Invoice</h2>
    </div>

    <form action="{{ route('admin.invoices.store') }}" method="POST">
        @csrf
        @include('admin.invoices.partials.form')
    </form>
</div>
@endsection
