<?php

// ============================================================
// app/Http/Controllers/Admin/ShippingAdminController.php
// ============================================================

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ShippingRequest;
use Illuminate\Http\Request;
 
class ShippingAdminController extends Controller
{
    // public function __construct() { $this->middleware(['auth','admin']); }
 
    public function index(Request $request)
    {
        $query = ShippingRequest::with('user');
        if ($request->filled('status')) $query->where('shipment_status', $request->status);
        if ($request->filled('search')) {
            $query->where('tracking_number','like','%'.$request->search.'%')
                  ->orWhere('recipient_name','like','%'.$request->search.'%');
        }
        $shipments = $query->latest()->paginate(15)->withQueryString();
        return view('admin.shipping.index', compact('shipments'));
    }
 
    public function show(ShippingRequest $shipping)
    {
        $shipping->load('user');
        return view('admin.shipping.show', compact('shipping'));
    }
 
    public function updateStatus(Request $request, ShippingRequest $shipping)
    {
        $request->validate([
            'shipment_status' => 'required|in:pending,confirmed,processing,shipped,in_transit,delivered,cancelled',
            'status_notes'    => 'nullable|string|max:500',
        ]);
        $shipping->update([
            'shipment_status' => $request->shipment_status,
            'status_notes'    => $request->status_notes,
        ]);
        return back()->with('success', 'Shipment status updated.');
    }
}