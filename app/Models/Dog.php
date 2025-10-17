<?php

namespace App\Models;

use App\Enums\DogStatus;
use App\Enums\SaleStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\WithFileUploads;

class Dog extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'additional_images' => 'array',
        'sale_status' => SaleStatus::class,
        'status' => DogStatus::class,
    ];

    public function registries(): BelongsToMany
    {
        return $this->belongsToMany(Registry::class);
    }

    public function tags(): belongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    protected function additionalImages(): Attribute
    {
        return Attribute::get(function ($value) {
            $images = is_array($value) ? $value : json_decode($value, true) ?? [];
            return collect($images)
                ->map(fn ($image) => cloudinary_url($image))
                ->toArray();
        });
    }


    protected function displayImage():Attribute
    {
        return Attribute::get(fn ($value) => cloudinary_url($value));
    }

    public function invoice()
    {
        return $this->HasOne(DogInvoice::class);
    }

}
