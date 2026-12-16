<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'mission',
        'vision',
        'description',
        'user_id',
    ];
}
