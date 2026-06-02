<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitRequest extends Model
{
    protected $fillable = [
        'property_id',
        'firstname',
        'lastname',
        'email',
        'phone',
        'message',
        'status',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}

