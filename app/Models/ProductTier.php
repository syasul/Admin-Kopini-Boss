<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductTier extends Model
{
    protected $fillable = ['product_id', 'min_quantity', 'price'];
}
