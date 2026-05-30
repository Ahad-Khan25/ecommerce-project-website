<?php
// ============================================================
// app/Models/ShippingRequest.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRequest extends Model
{
    protected $fillable = [
        'user_id', 'tracking_number', 'sender_name', 'sender_phone',
        'pickup_address', 'pickup_city', 'recipient_name', 'recipient_phone',
        'destination_address', 'destination_city', 'package_description',
        'package_weight', 'package_dimensions', 'declared_value',
        'shipping_cost', 'shipment_status', 'status_notes', 'estimated_delivery',
    ];

    protected $casts = [
        'estimated_delivery' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateTrackingNumber(): string
    {
        return 'SWF-' . strtoupper(substr(uniqid(), -8));
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->shipment_status) {
            'pending'    => 'Pending',
            'confirmed'  => 'Confirmed',
            'processing' => 'Processing',
            'shipped'    => 'Shipped',
            'in_transit' => 'In Transit',
            'delivered'  => 'Delivered',
            'cancelled'  => 'Cancelled',
            default      => 'Unknown',
        };
    }
}