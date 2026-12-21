<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lead extends Model
{
    use SoftDeletes;

    protected $table = 'leads';

    protected static function booted(): void
    {
        static::updated(function (Lead $lead) {
            if ($lead->wasChanged('status_id') && $lead->getOriginal('status_id') !== null) {
                try { \App\Services\LeadNotifier::statusChanged($lead); } catch (\Throwable $e) { report($e); }
            }
        });
    }

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'alternate_phone',
        'job_title',
        'company_name',
        'company_website',
        'industry',
        'company_size',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'status_id',
        'source_id',
        'pipeline_id',
        'pipeline_stage_id',
        'estimated_value',
        'currency',
        'score',
        'priority',
        'assigned_to',
        'created_by',
        'updated_by',
        'converted_by',
        'capture_method',
        'external_id',
        'landing_page',
        'referrer',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'email_consent',
        'sms_consent',
        'consent_at',
        'last_contacted_at',
        'next_follow_up_at',
        'converted_at',
        'description',
        'lost_reason',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'estimated_value' => 'decimal:2',
            'score' => 'integer',
            'email_consent' => 'boolean',
            'sms_consent' => 'boolean',
            'consent_at' => 'datetime',
            'last_contacted_at' => 'datetime',
            'next_follow_up_at' => 'datetime',
            'converted_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Lead Relationships
    |--------------------------------------------------------------------------
    */

    public function status(): BelongsTo
    {
        return $this->belongsTo(LeadStatus::class, 'status_id');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(LeadSource::class, 'source_id');
    }

    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(LeadPipeline::class, 'pipeline_id');
    }

    public function pipelineStage(): BelongsTo
    {
        return $this->belongsTo(
            LeadPipelineStage::class,
            'pipeline_stage_id'
        );
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function converter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'converted_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Lead Notes, Activities and Tasks
    |--------------------------------------------------------------------------
    */

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class, 'lead_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class, 'lead_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(LeadTask::class, 'lead_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Lead Deals
    |--------------------------------------------------------------------------
    */

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class, 'lead_id');
    }

    public function attachments(): HasMany
{
    return $this->hasMany(LeadAttachment::class, 'lead_id');
}

public function statusHistories(): HasMany
{
    return $this->hasMany(LeadStatusHistory::class, 'lead_id');
}

    /*
    |--------------------------------------------------------------------------
    | Lead Tags
    |--------------------------------------------------------------------------
    */

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            LeadTag::class,
            'lead_lead_tag',
            'lead_id',
            'lead_tag_id'
        );
    }
}

