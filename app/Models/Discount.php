<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Discount extends Model
{
   protected $fillable = ['end_date'];
   
    use HasFactory;
    use SoftDeletes;

    
}
