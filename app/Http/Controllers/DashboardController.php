<?php
// ============================================================
// app/Http/Controllers/DashboardController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShippingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user            = Auth::user();
        $recentOrders    = Order::where('user_id', $user->id)->latest()->take(5)->get();
        $recentShipments = ShippingRequest::where('user_id', $user->id)->latest()->take(5)->get();
        $totalOrders     = Order::where('user_id', $user->id)->count();
        $totalShipments  = ShippingRequest::where('user_id', $user->id)->count();
        $pendingOrders   = Order::where('user_id', $user->id)->where('order_status', 'pending')->count();

        return view('dashboard.index', compact(
            'user', 'recentOrders', 'recentShipments',
            'totalOrders', 'totalShipments', 'pendingOrders'
        ));
    }

    public function profile()
    {
        return view('dashboard.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city'    => 'nullable|string|max:100',
        ]);

        Auth::user()->update($request->only('name', 'phone', 'address', 'city'));

        return back()->with('success', 'Profile updated successfully.');
    }
}