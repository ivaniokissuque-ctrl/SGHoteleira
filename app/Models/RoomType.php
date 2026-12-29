<?php

namespace App\Models;

use App\Enums\RoomTypeStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'capacity',
        'price_per_night',
        'features',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => RoomTypeStatus::class,
            'price_per_night' => 'decimal:2',
        ];
    }
}
