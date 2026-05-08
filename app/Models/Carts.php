<?php
namespace App\Models;

use App\Models\CartItem;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;

class Carts extends Model
{
    protected $table = "carts";

    protected $fillable = [
        'customer_id',
        'session_id',
    ];

    /**
     * Get the customer that owns the cart.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the items within the cart.
     * (Assuming you will have a CartItem model)
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Calculate the total price of all items in the cart.
     */
    public function getTotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }
}
