<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyRequest extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'property_requests';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'request_type',
        'property_type',
        'urgent',
        'city',
        'location',
        'price',
        'car_parking_space',
        'no_of_bedrooms',
        'property_size',
        'description',
    ];
}
