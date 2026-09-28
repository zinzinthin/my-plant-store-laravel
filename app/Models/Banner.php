<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Casts\Localized;
use Carbon\Carbon;
use DateTime;

/*
show all banners except current time beyonds enddate
*/
class Banner extends Model
{
    
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cover',
        'title',
        'description',
        'status',
        'discount_id',
    ];

    protected $casts = [
        'title' => Localized::class,
        'description' => Localized::class,
        'status' => 'boolean',
        'discount_id' => 'integer',
    ];

    public static function getActiveBanners(){
        // $now = Carbon::now()->format('Y-m-d H:i:s');
        // return Banner::with('discount')->whereHas('discount',function ($query) use ($now){
        //     $query->where('status',1)->where('end_date','>=',$now);
        // })->get();
        $currentDate = Carbon::now()->format('Y-m-d H:i:s');

    return Banner::leftJoin('discounts', 'banners.discount_id', '=', 'discounts.id')
        ->where('banners.status', 1)
        ->where(function($query) use ($currentDate) {
            $query->where('discounts.id','!=',null)
                  ->where('discounts.status',1)
                  ->where('discounts.end_date','>=',$currentDate);

        })
        ->orWhere('banners.discount_id',null)
        ->select('banners.*','discounts.percentage as percentage','discounts.start_date as start_date','discounts.end_date as end_date')
        ->get();
    }

    public function discount(){
        return $this->belongsTo(Discount::class);
    }

    //handle for banner description
    public function hasDiscount(){
        return is_null($this->discount_id) ? false : true;
    }

    public function getDate($datestring)
    {
        $date = new DateTime($datestring);
        return $date->format('d-m-Y');
    }

   
}
