<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Hashtag extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'user_id',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = Str::kebab(ltrim($value, '#'));
    }

    public function getNameAttribute($value): string
    {
        return '#'.$value;
    }

    public function blogs(): BelongsToMany
    {
        return $this->belongsToMany(Blog::class, 'blog_hashtag');
    }
}
