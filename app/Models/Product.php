<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'sku', 'price', 'stock', 'image'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function inventoryTransactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function modifiers()
    {
        return $this->hasMany(ProductModifier::class);
    }

    public function tiers()
    {
        return $this->hasMany(ProductTier::class);
    }
}
