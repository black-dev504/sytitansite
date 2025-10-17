<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Registry extends Model
{
    protected $guarded = ['id'];

    public function dogs(): BelongsToMany
    {
        return $this->belongsToMany(Dog::class);
    }
}
