<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Spot extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'bottom_type',
        'min_depth',
        'max_depth',
        'legal_status',
        'validated',
        'access_type',
        'description',
        'species',
        'zone_id',
        'user_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'min_depth' => 'decimal:2',
            'max_depth' => 'decimal:2',
            'validated' => 'boolean',
            'zone_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seaReports(): HasMany
    {
        return $this->hasMany(SeaReport::class);
    }

    public function meetups(): HasMany
    {
        return $this->hasMany(Meetup::class);
    }
}
