<?php
namespace App\Models;

use App\Models\ProductAttributeValue;
use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    protected $table = "product_attributes";

    protected $fillable = [
        'name',
    ];

    /**
     * Get the values associated with this attribute.
     * (Assuming you will have a ProductAttributeValue model)
     */
    public function values()
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

}
