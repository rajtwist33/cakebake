<?php
namespace App\Models;

use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = "cart_items";

    protected $fillable = [
        'cart_id',
        'product_variant_id',
        'quantity',
        'custom_message',
        'delivery_date',
        'delivery_time',
    ];

    protected $casts = [
        'quantity'      => 'integer',
        'delivery_date' => 'date',
    ];

    /**
     * Get the cart that owns the item.
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the specific product variant added to the cart.
     */
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

}
