<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Forecast extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'date',
        'visibility',
        'visibility_level',
        'water_temperature',
        'air_temperature',
        'wind_speed',
        'wind_direction',
        'wave_height',
        'suitable',
        'zone_id',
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
            'date' => 'date',
            'visibility' => 'decimal:2',
            'water_temperature' => 'decimal:1',
            'air_temperature' => 'decimal:1',
            'wind_speed' => 'decimal:2',
            'wave_height' => 'decimal:2',
            'suitable' => 'boolean',
            'zone_id' => 'integer',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function tides(): HasMany
    {
        return $this->hasMany(Tide::class);
    }
}
