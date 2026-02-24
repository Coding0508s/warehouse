<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $fillable = ['slug', 'name', 'sort_order'];

    public function productItems()
    {
        return $this->hasMany(ProductItem::class, 'product_category_id');
    }
}
