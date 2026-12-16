<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class CompanyDetail extends Model implements HasMedia
{
    use HasFactory,HasUuids,InteractsWithMedia;

    public static function canCreate(): bool
    {
        return self::count() === 0;
    }

    public function canDelete(): bool
    {
        return false;
    }

    protected $fillable = [
        'user_id',
        'facebook',
        'instagram',
        'total_clients',
        'tiktok',
        'youtube',
        'linkedin',
        'whatsapp',
        'address',
        'contact',
        'email',
        'slogan',
        'website',
    ];
}
