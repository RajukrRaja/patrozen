
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <a href="{{ route('admin.services.index') }}" class="text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Services
            </a>
            <h1 class="h3 fw-bold mt-2 mb-0">Edit Service</h1>
        </div>

        <a href="{{ route('admin.services.show', $service) }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-eye me-1"></i>
            View Service
        </a>
    </div>

    @include('admin.services.partials.alerts')

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">Please fix the following errors:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.services.update', $service) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        @include('admin.services.partials.service-form', [
            'service' => $service,
            'submitLabel' => 'Save Changes'
        ])
    </form>
</div>
@endsection
