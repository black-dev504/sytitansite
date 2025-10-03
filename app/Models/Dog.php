<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dog extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'images' => 'array',
        'registries' => 'array',
    ];

    public function registries(): BelongsToMany
    {
        return $this->belongsToMany(Registry::class);
    }

    public function tags(): belongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function images():Attribute
    {
        return Attribute::get(fn ($value) =>
        collect($value)->map(fn ($image) => cloudinary_url($image))->toArray()
        );
    }


}
