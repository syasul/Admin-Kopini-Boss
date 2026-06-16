<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModifierOption extends Model
{
    protected $fillable = ['product_modifier_id', 'name', 'price_adjustment'];
}
