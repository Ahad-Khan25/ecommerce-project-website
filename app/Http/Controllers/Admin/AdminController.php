<?php
 
// ============================================================
// app/Http/Controllers/Admin/AdminController.php
// ============================================================
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingRequest;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
 
class AdminController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }
 
    public function dashboard()
    {
        $stats = [
            'total_users'      => User::where('role', 'customer')->count(),
            'total_products'   => Product::count(),
            'total_orders'     => Order::count(),
            'total_shipments'  => ShippingRequest::count(),
            'pending_orders'   => Order::where('order_status', 'pending')->count(),
            'pending_shipments'=> ShippingRequest::where('shipment_status', 'pending')->count(),
            'total_revenue'    => Payment::where('payment_status', 'paid')->sum('amount'),
            'monthly_revenue'  => Payment::where('payment_status', 'paid')
                                    ->whereMonth('created_at', now()->month)->sum('amount'),
        ];
 
        $recentOrders    = Order::with('user')->latest()->take(8)->get();
        $recentShipments = ShippingRequest::with('user')->latest()->take(8)->get();
 
        // Monthly orders for chart (last 6 months)
        $monthlyOrders = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total_price) as revenue')
        )
        ->whereYear('created_at', now()->year)
        ->groupBy('month')
        ->orderBy('month')
        ->get();
 
        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentShipments', 'monthlyOrders'));
    }
}