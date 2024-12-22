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

    function hasInstore(){
        return $this->in_stock > 0 ? true : false;
    }

    function getPrice(){
        $fullprice = $this->price;
        return $this->hasDiscount() ? $fullprice - ($fullprice * $this->discount->percentage / 100) : $fullprice;
    }

    function getSameProducts(){
        $same_name_products = $this->select('id','size_id')->where('name',$this->name)->get();
        return $same_name_products->reject(function ($product){
            return $product->id == $this->id;
        });

        // return $same_name_products->map(function ($product){
        //     return $product;
        // });
        // $same_name_products = array_filter($same_name_products,function($product) use ($item){
        //     return $product['id'] != $item->id;
        // });

        // $array = [];
        // foreach($same_name_products as $product){
        //     $itemsize = $product->size();
        //     array_push($array,$itemsize->size);
        // }
        // return $array;
    }


}
