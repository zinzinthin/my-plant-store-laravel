<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Casts\Localized;
use Carbon\Carbon;

class Product extends Model
{
    
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'price',
        'description',
        'detail',
        'in_stock',
        'pre_order',
        'trending_now',
        'status',
        'category_id',
        'type_id',
        'lifespan_id',
        'size_id',
        'collection_id',
        'discount_id',
        'flag',
    ];

    protected $casts = [
        'name' => Localized::class,
        'description' => Localized::class,
        'detail' => Localized::class,
        'pre_order' => 'boolean',
        'trending_now' => 'boolean',
        'status' => 'boolean',
        'price' => 'decimal:0',
    ];

    //START JOINING TABLES
    function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    function tags(){
        return $this->belongsToMany(Tag::class);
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

    function size()
    {
        return $this->belongsTo(Size::class);
    }

    function discount()
    {
        return $this->belongsTo(Discount::class);
    }
    //END JOINING TABLES


    //GET PRODUCTS
    static function activeItems()
    {
        return self::where('status', true);
    }

    function getSameProducts()
    {
        $same_name_products = $this->select('id', 'size_id')->where('name', $this->name)->get();
        return $same_name_products->reject(function ($product) {
            return $product->id == $this->id;
        });
    }

    function getProductsByTags($product){
        // return $this->tags()->inRandomOrder()->take(4)->get();
        return Product::whereHas('tags',function($query) use ($product){
            $query->whereIn('tag_id',$product->tags->pluck('id'));
            
        })->where('id','!=',$product->id)->where('in_stock','>',0)->inRandomOrder()->take(4)->get();
    }
    //END GET PRODUCTS


    //DISCOUNT
    function hasDiscount(): bool
    {

        if (!$this->discount_id) {
            return false;
        }
        $now = Carbon::now();
        $startdate = Carbon::createFromFormat("Y-m-d H:i:s", $this->discount->start_date);
        $enddate = Carbon::createFromFormat("Y-m-d H:i:s", $this->discount->end_date);
        /*
        $startdate->diffInSeconds($now,false) return positive when start date is earlier than now
        */
        return ($startdate->diffInSeconds($now, false) > 0 && $enddate->diffInSeconds($now, false) <= 0) ? true : false;
    }

    function countDiscountTime()
    {
        $now = Carbon::now();
        $enddate = Carbon::createFromFormat("Y-m-d H:i:s", $this->discount->end_date);
        $diff = $enddate->diff($now);

        return [
            [$diff->format('%d'),'Day'],
            [$diff->format('%h'),' Hour'],
            [$diff->format('%i'),'Min'],
            [$diff->format('%s'),'Sec'],
        ];
    }
    //END DISCOUNT

    function hasInstore()
    {
        return $this->in_stock > 0 ? true : false;
    }

    function getPrice()
    {
        $fullprice = $this->price;
        return $this->hasDiscount() ? $fullprice - ($fullprice * $this->discount->percentage / 100) : $fullprice;
    }

   
}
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