<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class MessageCeo extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'message_ceo';

    protected $fillable = [
        'name',
        'description',
        'fb',
        'linkedin',
    ];
}
