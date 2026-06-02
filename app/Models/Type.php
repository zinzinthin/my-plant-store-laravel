<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Type extends Model
{
  use HasFactory, SoftDeletes;

  protected $fillable = ['name', 'description', 'status'];
  protected $casts = [
    'name' => 'array',
  ];

  function products()
  {
    return $this->hasMany(Product::class);
  }

  function getProducts()
  {
    return $this->products
      ->where('status', 1)
      ->where('in_stock', '>', 0)
      ->where('pre_order', false)
      ->chunk(2);
  }

  function countProducts()
  {
    return count(
      $this->products
        ->where('status', true)
        ->get()
    );
  }
}
