<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancingProduct extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'min_tenor', 'max_tenor'];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
