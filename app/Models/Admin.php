<?php

namespace App\Models;

use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\AvoidDuplicateConstraintSoftDelete;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasApiTokens, Notifiable;
    use SoftDeletes, AvoidDuplicateConstraintSoftDelete;

    protected $fillable = [
        'slug',
        'name',
        'email',
        'password',
        'phone',
        'gender',
        'address',
        'profile',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    // create slug from name
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($admin) {
            $admin->slug = Str::slug($admin->name);
        });
    }

    public function getDuplicateAvoidColumns(): array
    {
        return ['email'];
    }
}

