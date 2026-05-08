<?php
namespace App\Models;

use App\Models\Category;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table    = "products";
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'sku',
        'base_price',
        'discount_price',
        'thumbnail',
        'is_customizable',
        'is_featured',
        'is_active',
        'preparation_time',
    ];

    protected $casts = [
        'base_price'       => 'decimal:2',
        'discount_price'   => 'decimal:2',
        'is_customizable'  => 'boolean',
        'is_featured'      => 'boolean',
        'is_active'        => 'boolean',
        'preparation_time' => 'integer',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
