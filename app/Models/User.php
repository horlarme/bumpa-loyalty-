<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $hidden = [
        'auth_id',
    ];

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, UserBadge::class)
            ->withPivot('unlocked_at')
            ->withTimestamps();
    }

    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class, UserAchievement::class)
            ->withPivot('unlocked_at')
            ->withTimestamps();
    }
}
