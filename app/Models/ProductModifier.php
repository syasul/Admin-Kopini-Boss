<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModifier extends Model
{
    protected $fillable = ['product_id', 'name', 'is_multiple'];

    public function options()
    {
        return $this->hasMany(ModifierOption::class);
    }
}
