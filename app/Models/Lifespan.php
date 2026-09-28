<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\Localized;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lifespan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'duration',
        'description',
        'status',
    ];

    protected $casts = [
        'duration' => Localized::class,
        'status' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
