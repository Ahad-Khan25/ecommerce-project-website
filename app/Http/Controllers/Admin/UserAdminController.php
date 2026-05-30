<?php
 
// ============================================================
// app/Http/Controllers/Admin/UserAdminController.php
// ============================================================
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
 
class UserAdminController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }
 
    public function index(Request $request)
    {
        $query = User::withCount('orders');
 
        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%');
        }
 
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
 
        $users = $query->latest()->paginate(20)->withQueryString();
 
        return view('admin.users.index', compact('users'));
    }
 
    public function show(User $user)
    {
        $user->load('orders.items', 'shippingRequests', 'payments');
 
        $stats = [
            'total_orders'    => $user->orders->count(),
            'total_spent'     => $user->orders->sum('total_price'),
            'total_shipments' => $user->shippingRequests->count(),
        ];
 
        return view('admin.users.show', compact('user', 'stats'));
    }
 
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:customer,admin',
        ]);
 
        // Prevent removing the only admin
        if ($user->isAdmin() && $request->role === 'customer') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Cannot remove the only administrator.');
            }
        }
 
        $user->update(['role' => $request->role]);
 
        return back()->with('success', 'User role updated to ' . ucfirst($request->role) . '.');
    }
}