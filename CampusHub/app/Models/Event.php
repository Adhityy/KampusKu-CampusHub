<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $category
 * @property Carbon $starts_at
 * @property string $location
 * @property int $capacity
 * @property string|null $image_url
 * @property int|null $reserved_seats
 */
class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'starts_at',
        'location',
        'capacity',
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(EventComment::class);
    }
}
