<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['name', 'price', 'description', 'in_stock', 'flag',];

    function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    function category()
    {
        return $this->belongsTo(Category::class);
    }

    function type()
    {
        return $this->belongsTo(ProductType::class);
    }

    function lifespan()
    {
        return $this->belongsTo(Lifespan::class);
    }

    function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    static function activeItems(){
        return self::where('status',true);
    }


}
