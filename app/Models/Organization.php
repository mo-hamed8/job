<?php

namespace App\Models;

use App\Enums\OrganizationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'city',
        'website',
        'careers_url',
        'linkedin_url',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => OrganizationType::class,
        ];
    }

    public function emails(): HasMany
    {
        return $this->hasMany(OrganizationEmail::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
