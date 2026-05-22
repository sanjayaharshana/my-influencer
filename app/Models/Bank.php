<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bank extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'slug',
        'logo_path',
        'sort_order',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function logoAssetUrl(): string
    {
        return asset($this->logo_path);
    }

    /** @param  \Illuminate\Database\Eloquent\Builder<static>  $query */
    public function scopeOrdered(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
