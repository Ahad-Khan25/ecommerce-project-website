<?php
// ============================================================
// app/Models/Order.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'subtotal', 'shipping_fee', 'total_price',
        'shipping_name', 'shipping_phone', 'shipping_address',
        'shipping_city', 'shipping_country', 'notes',
        'payment_status', 'order_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(uniqid());
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->order_status) {
            'pending'    => 'badge-warning',
            'processing' => 'badge-info',
            'shipped'    => 'badge-primary',
            'delivered'  => 'badge-success',
            'cancelled'  => 'badge-danger',
            default      => 'badge-secondary',
        };
    }

    public function shippingRequest()
    {
        return $this->hasOne(ShippingRequest::class);
    }
}