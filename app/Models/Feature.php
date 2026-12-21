<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'type',
    'description',
    'icon_key',
    'icon_path',
    'image_path',
    'points',
    'sort_order',
    'is_active',
])]
class Feature extends Model
{
    protected function casts(): array
    {
        return [
            'points' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
