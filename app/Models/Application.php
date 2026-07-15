<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Enums\OpportunityType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'job_title',
        'opportunity_type',
        'status',
        'job_url',
        'closing_date',
        'test_date',
        'interview_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'opportunity_type' => OpportunityType::class,
            'status' => ApplicationStatus::class,
            'closing_date' => 'date',
            'test_date' => 'datetime',
            'interview_date' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('job_title', 'like', "%{$term}%")
                ->orWhereHas('organization', function (Builder $query) use ($term) {
                    $query->where('name', 'like', "%{$term}%");
                });
        });
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeOpportunityType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('opportunity_type', $type) : $query;
    }

    public function scopeUpcomingInterviews(Builder $query): Builder
    {
        return $query->whereNotNull('interview_date')->where('interview_date', '>=', now());
    }

    public function scopeUpcomingTests(Builder $query): Builder
    {
        return $query->whereNotNull('test_date')->where('test_date', '>=', now());
    }
}
