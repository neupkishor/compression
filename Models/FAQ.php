<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'FAQs';

    protected $fillable = [
        'question',
        'answer',
        'user_id',
    ];
}
