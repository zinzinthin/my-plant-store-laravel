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

    //START JOINING TABLES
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
        return $this->belongsTo(Type::class);
    }

    function lifespan()
    {
        return $this->belongsTo(Lifespan::class);
    }

    function size(){
        return $this->belongsTo(Size::class);
    }

    function discount()
    {
        return $this->belongsTo(Discount::class);
    }
    //END JOINING TABLES

    static function activeItems(){
        return self::where('status',true);
    }

    function hasDiscount() : bool{
        return isset($this->discount_id) ? true : false;
    }

    function getPrice(){
        $fullprice = $this->price;
        return $this->hasDiscount() ? $fullprice - ($fullprice * $this->discount->percentage / 100) : $fullprice;
    }

    // function getActiveSize(){
    //     $size = $this->sizes()->wherePivot('is_active',1)->first();
    //     return $size['size'];
    // }

    // function getAllSizes(){
    //     return $this->sizes()
    //     ->select('product_id','sizes.size')
    //     ->distinct()
    //     ->get();
    // }


}
