<?php
namespace App\Models;

use App\Models\ProductAttribute;
use Illuminate\Database\Eloquent\Model;

class ProductAttributeValue extends Model
{
    protected $table = "product_attribute_values";

    protected $fillable = [
        'product_attribute_id',
        'value',
    ];

    /**
     * Get the attribute (category) that owns this value.
     */
    public function attribute()
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }
}
