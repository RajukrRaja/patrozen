@extends('layouts.admin')
@section('title', 'Reports')
@section('content')
<header class="crm-page-heading"><div><h1>Reports</h1></div>@include('partials.workspace-report-filter')</header>
<div class="crm-main-grid">@include('partials.workspace-finance') @include('partials.workspace-pipeline')</div>
<div class="crm-main-grid">@include('partials.workspace-lead-report') @include('partials.workspace-sources')</div>
<div class="crm-report-grid">
    @include('partials.workspace-count-report', ['widget' => 'invoice-status', 'icon' => 'receipt', 'heading' => 'Invoice overview', 'counts' => $invoiceStatuses, 'destination' => route('admin.invoices.index')])
    @include('partials.workspace-count-report', ['widget' => 'project-status', 'icon' => 'folder2-open', 'heading' => 'Projects overview', 'counts' => $projectStatuses, 'destination' => route('admin.projects.index')])
    @include('partials.workspace-count-report', ['widget' => 'task-status', 'icon' => 'list-check', 'heading' => 'Tasks overview', 'counts' => $taskStatuses, 'destination' => route('admin.tasks.index')])
</div>
@endsection
