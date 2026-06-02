<?php

namespace App\Models;

use App\Models\VisitRequest;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'title',
        'description',
        'city',
        'address',
        'price',
        'surface',
        'rooms',
        'type',
        'status',
        'image_url',
    ];

    public function visitRequests()
    {
        return $this->hasMany(VisitRequest::class);
    }
}
