<?php
 
// ============================================================
// app/Http/Controllers/ProductController.php
// ============================================================
namespace App\Http\Controllers;
 
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
 
class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->active();
 
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'   => $query->orderBy('price', 'asc'),
                'price_desc'  => $query->orderBy('price', 'desc'),
                'newest'      => $query->orderBy('created_at', 'desc'),
                'featured'    => $query->orderBy('is_featured', 'desc'),
                default       => $query->orderBy('created_at', 'desc'),
            };
        } else {
            $query->orderBy('created_at', 'desc');
        }
 
        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::all();
 
        return view('products.index', compact('products', 'categories'));
    }
 
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();
 
        return view('products.show', compact('product', 'related'));
    }
}