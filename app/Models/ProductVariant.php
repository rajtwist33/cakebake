<?php
namespace App\Models;

use App\Models\Product;
use App\Models\ProductAttributeValue;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $table    = "product_variants";
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'price',
        'discount_price',
        'stock',
        'weight',
        'weight_unit',
        'is_eggless',
        'is_active',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'discount_price' => 'decimal:2',
        'stock'          => 'integer',
        'weight'         => 'float',
        'is_eggless'     => 'boolean',
        'is_active'      => 'boolean',
    ];

    /**
     * Get the product that owns the variant.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(ProductAttributeValue::class, 'product_variant_attribute_value');
    }
}
