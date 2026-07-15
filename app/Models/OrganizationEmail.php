<?php

namespace App\Models;

use App\Enums\OrganizationEmailType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'email',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'type' => OrganizationEmailType::class,
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
