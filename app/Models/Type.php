<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Type extends Model
{
    use HasFactory;
    use SoftDeletes;

    function products(){
        return $this->hasMany(Product::class);
    }

    function getProducts(){  
      return $this->products->where('status',1)->where('pre_order',false)->chunk(2);
    }
}
