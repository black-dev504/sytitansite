<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DogInvoice extends Model
{
    protected $guarded = ['id'];

    public function dog()
    {
        return $this->belongsTo(Dog::class);
    }
}
