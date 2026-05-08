<?php
namespace App\Models;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = "orders";

    protected $fillable = [
        'order_number',
        'customer_id',
        'address_id',
        'sub_total',
        'discount_amount',
        'delivery_charge',
        'tax_amount',
        'grand_total',
        'payment_status',
        'order_status',
        'notes',
        'delivery_datetime',
    ];

    protected $casts = [
        'sub_total'         => 'decimal:2',
        'discount_amount'   => 'decimal:2',
        'delivery_charge'   => 'decimal:2',
        'tax_amount'        => 'decimal:2',
        'grand_total'       => 'decimal:2',
        'delivery_datetime' => 'datetime',
    ];

    /**
     * Get the customer who placed the order.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the shipping address used for this order.
     */
    public function address()
    {
        return $this->belongsTo(CustomerAddress::class, 'address_id');
    }

    /**
     * Get the items associated with the order.
     * (Assuming an OrderItem model will be created)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
