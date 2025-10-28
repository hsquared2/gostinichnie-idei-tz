<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasFactory;

    public $timestamps = false;

    public function scopeIsActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
