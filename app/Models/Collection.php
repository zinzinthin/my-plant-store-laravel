<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Collection extends Model
{
    
    use SoftDeletes;

    public function getRouteKeyName()
    {
        return "name";
    }

    public function label(){
        return $this->belongsTo(Label::class);
    }

    public function products(){
        return $this->hasMany(Product::class);
    }

    public function blogs(){
        return $this->hasMany(Blog::class);
    }
}
