<?php
// ============================================================
// app/Http/Controllers/HomeController.php
// ============================================================

namespace App\Http\Controllers;
 
use App\Models\Product;
use App\Models\Category;
 
class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->featured()
            ->latest()
            ->take(8)
            ->get();
 
        $categories = Category::withCount(['products' => function($q) {
            $q->where('is_active', true);
        }])->get();
 
        return view('home', compact('featuredProducts', 'categories'));
    }
}