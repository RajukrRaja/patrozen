
@extends('layouts.admin')

@section('title', 'Create User')
@section('page-title', 'Create User')
@section('page-subtitle', 'User Management')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Create New User
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Add an account and assign its access role.
            </p>
        </div>

        <a href="{{ url('/admin/users') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Back to Users
        </a>
    </div>

    <form method="POST"
          action="{{ url('/admin/users') }}"
          class="glass-card overflow-hidden rounded-2xl">

        @csrf

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-semibold text-slate-900">
                Basic Information
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Fields marked with * are required.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

            {{-- Full Name --}}
            <div>
                <label for="name"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Full Name *
                </label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="Enter full name"
                >

                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Email Address *
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="name@example.com"
                >

                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div>
                <label for="phone"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Phone
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="Phone number"
                >

                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Company Name --}}
            <div>
                <label for="company_name"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Company Name
                </label>

                <input
                    id="company_name"
                    name="company_name"
                    type="text"
                    value="{{ old('company_name') }}"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="Company or organization"
                >

                @error('company_name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Company Website --}}
            <div>
                <label for="company_website"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Company Website
                </label>

                <input
                    id="company_website"
                    name="company_website"
                    type="url"
                    value="{{ old('company_website') }}"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="https://example.com"
                >

                @error('company_website')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Role --}}
            <div>
                <label for="role"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Role *
                </label>

                <select
                    id="role"
                    name="role"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                >
                    <option value="client" @selected(old('role', 'client') === 'client')>
                        Client
                    </option>
                    <option value="manager" @selected(old('role') === 'manager')>
                        Manager
                    </option>
                    <option value="admin" @selected(old('role') === 'admin')>
                        Admin
                    </option>
                </select>

                @error('role')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Account Status *
                </label>

                <select
                    id="status"
                    name="status"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                >
                    <option value="active" @selected(old('status', 'active') === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(old('status') === 'inactive')>
                        Inactive
                    </option>
                    <option value="suspended" @selected(old('status') === 'suspended')>
                        Suspended
                    </option>
                </select>

                @error('status')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bio --}}
            <div class="md:col-span-2">
                <label for="bio"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Bio
                </label>

                <textarea
                    id="bio"
                    name="bio"
                    rows="3"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="Short description (optional)"
                >{{ old('bio') }}</textarea>

                @error('bio')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Password *
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="Minimum 8 characters"
                >

                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label for="password_confirmation"
                       class="mb-2 block text-sm font-medium text-slate-700">
                    Confirm Password *
                </label>

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    placeholder="Re-enter password"
                >
            </div>

        </div>

        {{-- Form Actions --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-4 sm:flex-row sm:justify-end">

            <a href="{{ url('/admin/users') }}"
               class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>

            <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
            >
                Create User
            </button>

        </div>
    </form>
</div>
@endsection
