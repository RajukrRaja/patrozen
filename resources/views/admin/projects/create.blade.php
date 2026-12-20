
{{-- resources/views/admin/projects/create.blade.php --}}

@extends('layouts.admin')

@section('title', 'Create Project')

@section('content')
<div class="pm-page">
    <div class="pm-heading">
        <div>
            <h1>Create Project</h1>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="pm-btn light">Back</a>
    </div>

    @if($errors->any())
        <div class="pm-alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.projects.store') }}" method="POST" class="pm-card pm-form">
        @csrf

        <div class="pm-form-grid">
            <div class="pm-field">
                <label>Project Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="Website redesign">
            </div>

            <div class="pm-field">
                <label>Project Type</label>
                <input type="text" name="project_type" value="{{ old('project_type') }}" placeholder="Web development">
            </div>

            <div class="pm-field">
                <label>Client Name</label>
                <input type="text" name="client_name" value="{{ old('client_name') }}">
            </div>

            <div class="pm-field">
                <label>Client Email</label>
                <input type="email" name="client_email" value="{{ old('client_email') }}">
            </div>

            <div class="pm-field">
                <label>Project Owner</label>
                <select name="owner_id">
                    <option value="">Assign to me</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected(old('owner_id') == $user->id)>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Budget</label>
                <input type="number" name="budget" value="{{ old('budget', 0) }}" min="0" step="0.01">
            </div>

            <div class="pm-field">
                <label>Currency</label>
                <select name="currency">
                    @foreach(['INR','USD','EUR','GBP'] as $currency)
                        <option value="{{ $currency }}" @selected(old('currency', 'INR') === $currency)>
                            {{ $currency }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}">
            </div>

            <div class="pm-field">
                <label>Planned End Date</label>
                <input type="date" name="planned_end_date" value="{{ old('planned_end_date') }}">
            </div>

            <div class="pm-field">
                <label>Priority *</label>
                <select name="priority" required>
                    @foreach(['low','medium','high','critical'] as $priority)
                        <option value="{{ $priority }}" @selected(old('priority', 'medium') === $priority)>
                            {{ ucfirst($priority) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Status *</label>
                <select name="status" required>
                    @foreach(['draft','planning','active','on_hold','completed','cancelled','archived'] as $status)
                        <option value="{{ $status }}" @selected(old('status', 'planning') === $status)>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field">
                <label>Visibility *</label>
                <select name="visibility" required>
                    @foreach(['private','team','organization'] as $visibility)
                        <option value="{{ $visibility }}" @selected(old('visibility', 'team') === $visibility)>
                            {{ ucfirst($visibility) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pm-field full">
                <label>Description</label>
                <textarea name="description" rows="5" placeholder="Project overview, goals and expected outcome...">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="pm-form-footer">
            <a href="{{ route('admin.projects.index') }}" class="pm-btn light">Cancel</a>
            <button type="submit" class="pm-btn">Create Project</button>
        </div>
    </form>
</div>

<style>
.pm-page{padding:24px;color:#252525}.pm-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;gap:15px}.pm-heading h1{margin:0 0 6px;font-size:27px}.pm-heading p{margin:0;color:#777}.pm-btn{display:inline-block;border:0;border-radius:7px;background:#f47721;color:white;padding:11px 16px;text-decoration:none;font-weight:600;cursor:pointer}.pm-btn.light{background:white;color:#444;border:1px solid #ddd}.pm-card{background:white;border:1px solid #eee;border-radius:12px;padding:24px}.pm-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}.pm-field{display:flex;flex-direction:column;gap:8px;min-width:0}.pm-field label{font-size:14px;font-weight:600}.pm-field input,.pm-field select,.pm-field textarea{width:100%;box-sizing:border-box;padding:11px 12px;border:1px solid #ddd;border-radius:7px;font:inherit;background:#fff}.pm-field textarea{resize:vertical}.pm-field.full{grid-column:1/-1}.pm-form-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid #eee}.pm-alert{background:#fff0f0;color:#a32121;padding:12px;border-radius:8px;margin-bottom:16px}.pm-alert ul{margin:0;padding-left:20px}@media(max-width:700px){.pm-page{padding:14px}.pm-form-grid{grid-template-columns:1fr}.pm-field.full{grid-column:auto}.pm-card{padding:16px}.pm-heading{align-items:flex-start}}
</style>
@endsection
