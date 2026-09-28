<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\Localized;
use Illuminate\Database\Eloquent\SoftDeletes;

class Size extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'size',
        'description',
        'status',
    ];

    protected $casts = [
        'size' => Localized::class,
        'status' => 'boolean',
    ];
}
