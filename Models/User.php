<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable implements FilamentUser, HasMedia, HasAvatar
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids,InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function canAccessFilament(): bool
    {
        return $this->role()->where('name', 'admin')->exists();
    }

    /**
     * Determine whether the user may access the requested Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->canAccessFilament();
    }

    public function assignRole(string $role): void
    {
        $role = Role::where('name', $role)->firstOrFail();
        $this->role()->associate($role);
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $avatar = $this->getFirstMediaUrl();

        return $avatar ?? $this->avatar_url;
    }

    //accessor for avatar
    public function getAvatarAttribute(): ?string
    {
        $avatar = $this->getFirstMediaUrl();
        if (! $avatar) {
            $name = Str::of($this->name)
                ->trim()
                ->explode(' ')
                ->map(fn (string $segment): string => filled($segment) ? mb_substr($segment, 0, 1) : '')
                ->join(' ');

            return 'https://ui-avatars.com/api/?name='.urlencode($name).'&color=FFFFFF&background=111827';
        }

        return $avatar;
    }
}
