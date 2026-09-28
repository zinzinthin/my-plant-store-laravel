<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\Localized;
use Illuminate\Database\Eloquent\SoftDeletes;

class Collection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cover',
        'name',
        'slug',
        'description',
        'status',
        'show_at_plant',
        'show_at_blog',
        'label_id',
    ];

    protected $casts = [
        'name' => Localized::class,
        'status' => 'boolean',
        'show_at_plant' => 'boolean',
        'show_at_blog' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return "name";
    }

    public function label()
    {
        return $this->belongsTo(Label::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
}
