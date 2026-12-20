<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class LeadFilters
{
    public static function apply(Builder $query, Request $request): Builder
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:191'],
            'status_id' => ['nullable', 'integer', Rule::exists('lead_statuses', 'id')],
            'source_id' => ['nullable', 'integer', Rule::exists('lead_sources', 'id')],
            'priority' => ['nullable', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:100'],
            'contact_filter' => ['nullable', Rule::in(['not_contacted', 'contacted'])],
            'follow_up_filter' => ['nullable', Rule::in(['overdue', 'today', 'upcoming', 'none'])],
            'per_page' => ['nullable', Rule::in(['25', '100', '200', '500', 'all'])],
            'date_filter' => ['nullable', Rule::in(['today', 'weekly', 'monthly', 'custom'])],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ]);

        self::applyLeadDateFilter($query, $request);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('alternate_phone', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('state', 'like', "%{$search}%")
                    ->orWhere('industry', 'like', "%{$search}%");
            });
        }

        foreach (['status_id', 'source_id', 'priority'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        foreach (['city', 'state', 'industry'] as $filter) {
            if ($request->filled($filter)) {
                $value = trim($request->input($filter));
                $query->where($filter, $value);
            }
        }

        if ($request->input('contact_filter') === 'not_contacted') {
            $query->whereNull('last_contacted_at');
        } elseif ($request->input('contact_filter') === 'contacted') {
            $query->whereNotNull('last_contacted_at');
        }

        $now = now();
        switch ($request->input('follow_up_filter')) {
            case 'overdue':
                $query->whereNotNull('next_follow_up_at')
                    ->where('next_follow_up_at', '<', $now);
                break;
            case 'today':
                $query->whereNotNull('next_follow_up_at')
                    ->whereBetween('next_follow_up_at', [$now->copy()->startOfDay(), $now->copy()->endOfDay()]);
                break;
            case 'upcoming':
                $query->whereNotNull('next_follow_up_at')
                    ->where('next_follow_up_at', '>', $now->copy()->endOfDay());
                break;
            case 'none':
                $query->whereNull('next_follow_up_at');
                break;
        }

        return $query;
    }

    private static function applyLeadDateFilter($query, Request $request): void
    {
        $dateFilter = $request->input('date_filter');

        if ($dateFilter === 'today') {
            $query->whereDate('created_at', today());
            return;
        }

        if ($dateFilter === 'weekly') {
            $query->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ]);
            return;
        }

        if ($dateFilter === 'monthly') {
            $query->whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ]);
            return;
        }

        if ($dateFilter === 'custom') {
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');

            if ($dateFrom && $dateTo) {
                $query->whereBetween('created_at', [
                    \Illuminate\Support\Carbon::parse($dateFrom)->startOfDay(),
                    \Illuminate\Support\Carbon::parse($dateTo)->endOfDay(),
                ]);
                return;
            }

            if ($dateFrom) {
                $query->where('created_at', '>=', \Illuminate\Support\Carbon::parse($dateFrom)->startOfDay());
            }

            if ($dateTo) {
                $query->where('created_at', '<=', \Illuminate\Support\Carbon::parse($dateTo)->endOfDay());
            }
        }
    }

}
