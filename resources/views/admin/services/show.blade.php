
@extends('layouts.admin')

@section('content')
@php
    $listValue = function ($value) {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = json_last_error() === JSON_ERROR_NONE ? $decoded : preg_split('/\r\n|\r|\n/', $value);
        }

        if (!is_array($value)) {
            return [];
        }

        return collect($value)
            ->flatten()
            ->map(fn ($item) => is_scalar($item) ? trim((string) $item) : '')
            ->filter(fn ($item) => $item !== '')
            ->values()
            ->all();
    };

    $highlights = $listValue($service->highlights ?? []);
    $deliverables = $listValue($service->deliverables ?? []);
    $technologies = $listValue($service->technologies ?? []);
    $plans = $service->pricingPlans ?? collect();
@endphp

<style>
    .service-show {
        --service-border: var(--bs-border-color, #e5e7eb);
        --service-muted: var(--bs-secondary-color, #6b7280);
        --service-surface: var(--bs-tertiary-bg, #f8fafc);
        color: var(--bs-body-color);
    }

    .service-show .service-card {
        background: var(--bs-body-bg);
        border: 1px solid var(--service-border);
        border-radius: 16px;
        padding: 24px;
        height: 100%;
        min-width: 0;
    }

    .service-show .service-hero {
        border-radius: 18px;
        padding: 28px;
        background: var(--service-surface);
        border: 1px solid var(--service-border);
    }

    .service-show .service-icon {
        width: 76px;
        height: 76px;
        border-radius: 16px;
        object-fit: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bs-body-bg);
        border: 1px solid var(--service-border);
        font-size: 30px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .service-show .service-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .service-show .muted {
        color: var(--service-muted);
    }

    .service-show .detail-label {
        color: var(--service-muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 6px;
    }

    .service-show .detail-value {
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .service-show .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 12px;
    }

    .service-show .feature-list li {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        overflow-wrap: anywhere;
    }

    .service-show .feature-list i {
        color: var(--bs-success);
        margin-top: 4px;
    }

    .service-show .plan-card {
        border: 1px solid var(--service-border);
        border-radius: 14px;
        padding: 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
    }

    .service-show .plan-price {
        font-size: 28px;
        line-height: 1.2;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .service-show .plan-feature-list {
        padding-left: 18px;
        margin: 0;
        display: grid;
        gap: 8px;
        overflow-wrap: anywhere;
    }

    .service-show .section-title {
        font-size: 17px;
        font-weight: 750;
        margin-bottom: 18px;
    }

    .service-show .service-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 999px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 700;
    }

    .service-show .badge-active {
        color: var(--bs-success-text-emphasis, #146c43);
        background: var(--bs-success-bg-subtle, #d1e7dd);
    }

    .service-show .badge-inactive {
        color: var(--bs-secondary-color);
        background: var(--service-surface);
        border: 1px solid var(--service-border);
    }

    .service-show .empty-state {
        border: 1px dashed var(--service-border);
        border-radius: 14px;
        padding: 34px 20px;
        text-align: center;
    }

    .service-show .meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .service-show .action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    @media (max-width: 767.98px) {
        .service-show .service-card {
            padding: 18px;
        }

        .service-show .service-hero {
            padding: 20px;
        }

        .service-show .meta-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .service-show .service-hero-content {
            align-items: flex-start !important;
            flex-direction: column;
        }

        .service-show .plan-price {
            font-size: 24px;
        }
    }
</style>

<div class="container-fluid py-4 service-show">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="{{ route('admin.services.index') }}" class="text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-1"></i>
                Back to Services
            </a>

            <h1 class="h3 fw-bold mt-2 mb-1">Service Details</h1>
        </div>

        <div class="action-group">
            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square me-1"></i>
                Edit Service
            </a>

            <a href="{{ route('admin.pricing-plans.create', ['service_id' => $service->id]) }}"
               class="btn btn-outline-primary">
                <i class="fa-solid fa-plus me-1"></i>
                Add Pricing Plan
            </a>
        </div>
    </div>

    @include('admin.services.partials.alerts')

    <div class="service-hero mb-4">
        <div class="d-flex flex-wrap align-items-center gap-4 service-hero-content">
            <div class="service-icon">
                @if (!empty($service->thumbnail))
                    <img src="{{ asset('storage/' . ltrim($service->thumbnail, '/')) }}"
                         alt="{{ $service->name }}"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <i class="fa-solid fa-layer-group" style="display:none"></i>
                @elseif (!empty($service->icon))
                    <i class="{{ $service->icon }}"></i>
                @else
                    <i class="fa-solid fa-layer-group"></i>
                @endif
            </div>

            <div class="flex-grow-1 min-w-0">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="service-badge {{ $service->is_active ? 'badge-active' : 'badge-inactive' }}">
                        <i class="fa-solid {{ $service->is_active ? 'fa-circle-check' : 'fa-circle-pause' }}"></i>
                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                    </span>

                    @if ($service->is_featured)
                        <span class="badge text-bg-warning">
                            <i class="fa-solid fa-star me-1"></i> Featured
                        </span>
                    @endif
                </div>

                <h2 class="h3 fw-bold mb-2">{{ $service->name }}</h2>

                @if ($service->tagline)
                    <p class="muted mb-2">{{ $service->tagline }}</p>
                @endif

                <div class="small muted">
                    <i class="fa-solid fa-link me-1"></i>
                    {{ $service->slug }}
                </div>
            </div>

            <div>
                <div class="detail-label">Starting Price</div>
                <div class="h3 fw-bold mb-1">
                    {{ strtoupper($service->currency ?? 'INR') }}
                    {{ number_format((float) ($service->starting_price ?? 0), 2) }}
                </div>

                @if ($service->delivery_days)
                    <div class="small muted">
                        <i class="fa-regular fa-clock me-1"></i>
                        {{ $service->delivery_days }} days delivery
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-8">
            <div class="service-card">
                <h3 class="section-title">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    Overview
                </h3>

                <div class="meta-grid mb-4">
                    <div>
                        <div class="detail-label">Category</div>
                        <div class="detail-value">
                            {{ $service->category->name ?? 'Uncategorized' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Delivery Time</div>
                        <div class="detail-value">
                            {{ $service->delivery_days ? $service->delivery_days . ' days' : 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Created</div>
                        <div class="detail-value">
                            {{ $service->created_at?->format('d M Y, h:i A') ?? '—' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">
                            {{ $service->updated_at?->format('d M Y, h:i A') ?? '—' }}
                        </div>
                    </div>
                </div>

                <div class="detail-label">Description</div>

                @if ($service->description)
                    <div class="text-break" style="line-height:1.8">
                        {!! nl2br(e($service->description)) !!}
                    </div>
                @else
                    <p class="muted mb-0">No description added yet.</p>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="service-card">
                <h3 class="section-title">
                    <i class="fa-solid fa-chart-simple me-2"></i>
                    Service Summary
                </h3>

                <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                    <span class="muted">Pricing Plans</span>
                    <span class="fw-bold">{{ $plans->count() }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                    <span class="muted">Highlights</span>
                    <span class="fw-bold">{{ count($highlights) }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                    <span class="muted">Deliverables</span>
                    <span class="fw-bold">{{ count($deliverables) }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center py-3">
                    <span class="muted">Technologies</span>
                    <span class="fw-bold">{{ count($technologies) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-4">
            <div class="service-card">
                <h3 class="section-title">
                    <i class="fa-solid fa-list-check me-2"></i>
                    Highlights
                </h3>

                @if (count($highlights))
                    <ul class="feature-list">
                        @foreach ($highlights as $highlight)
                            <li>
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ $highlight }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="muted mb-0">No highlights added yet.</p>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="service-card">
                <h3 class="section-title">
                    <i class="fa-solid fa-box-open me-2"></i>
                    Deliverables
                </h3>

                @if (count($deliverables))
                    <ul class="feature-list">
                        @foreach ($deliverables as $deliverable)
                            <li>
                                <i class="fa-solid fa-check"></i>
                                <span>{{ $deliverable }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="muted mb-0">No deliverables added yet.</p>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="service-card">
                <h3 class="section-title">
                    <i class="fa-solid fa-code me-2"></i>
                    Technologies
                </h3>

                @if (count($technologies))
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($technologies as $technology)
                            <span class="badge rounded-pill text-bg-secondary">
                                {{ $technology }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="muted mb-0">No technologies added yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="service-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="section-title mb-1">
                    <i class="fa-solid fa-tags me-2"></i>
                    Pricing Plans
                </h3>
                <p class="muted small mb-0">
                    Manage pricing options for {{ $service->name }}.
                </p>
            </div>

            <a href="{{ route('admin.pricing-plans.create', ['service_id' => $service->id]) }}"
               class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i>
                Add Pricing Plan
            </a>
        </div>

        @if ($plans->isNotEmpty())
            <div class="row g-3">
                @foreach ($plans as $plan)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="plan-card">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                <div class="fw-bold fs-5 text-break">
                                    {{ $plan->name }}
                                </div>

                                <div class="d-flex flex-wrap gap-1">
                                    @if ($plan->is_featured)
                                        <span class="badge text-bg-warning">Featured</span>
                                    @endif

                                    <span class="badge {{ $plan->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="plan-price">
                                    {{ strtoupper($plan->currency ?? 'INR') }}
                                    {{ number_format((float) $plan->price, 2) }}
                                </div>

                                @if ($plan->compare_at_price !== null && (float) $plan->compare_at_price > (float) $plan->price)
                                    <div class="muted small text-decoration-line-through mt-1">
                                        {{ strtoupper($plan->currency ?? 'INR') }}
                                        {{ number_format((float) $plan->compare_at_price, 2) }}
                                    </div>
                                @endif

                                <div class="small muted mt-2">
                                    {{ match ($plan->billing_type) {
                                        'monthly' => 'Billed monthly',
                                        'quarterly' => 'Billed quarterly',
                                        'yearly' => 'Billed yearly',
                                        default => 'One-time payment',
                                    } }}
                                </div>
                            </div>

                            @if ($plan->description)
                                <p class="muted small mb-0">
                                    {{ $plan->description }}
                                </p>
                            @endif

                            @php
                                $planFeatures = $listValue($plan->features ?? []);
                            @endphp

                            @if (count($planFeatures))
                                <ul class="plan-feature-list small">
                                    @foreach ($planFeatures as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="small muted mt-auto">
                                @if ($plan->delivery_days)
                                    <div class="mb-1">
                                        <i class="fa-regular fa-clock me-1"></i>
                                        {{ $plan->delivery_days }} days delivery
                                    </div>
                                @endif

                                <div>
                                    <i class="fa-solid fa-rotate me-1"></i>
                                    @if ($plan->unlimited_revisions)
                                        Unlimited revisions
                                    @else
                                        {{ $plan->revision_limit ?? 0 }} revisions
                                    @endif
                                </div>
                            </div>

                            <div class="action-group pt-3 border-top">
                                <a href="{{ route('admin.pricing-plans.show', $plan) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-eye me-1"></i>
                                    View
                                </a>

                                <a href="{{ route('admin.pricing-plans.edit', $plan) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-pen me-1"></i>
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.pricing-plans.destroy', $plan) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this pricing plan?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash me-1"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="mb-3">
                    <i class="fa-solid fa-tags fa-2x muted"></i>
                </div>

                <h4 class="h6 fw-bold">No pricing plans yet</h4>

                <p class="muted mb-3">
                    Create a pricing plan to define packages and pricing for this service.
                </p>

                <a href="{{ route('admin.pricing-plans.create', ['service_id' => $service->id]) }}"
                   class="btn btn-primary">
                    <i class="fa-solid fa-plus me-1"></i>
                    Create First Plan
                </a>
            </div>
        @endif
    </div>

    <div class="service-card">
        <h3 class="section-title">
            <i class="fa-solid fa-magnifying-glass me-2"></i>
            SEO Information
        </h3>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="detail-label">Meta Title</div>
                <div class="text-break">
                    {{ $service->meta_title ?: 'Not configured' }}
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="detail-label">Meta Description</div>
                <div class="text-break">
                    {{ $service->meta_description ?: 'Not configured' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
