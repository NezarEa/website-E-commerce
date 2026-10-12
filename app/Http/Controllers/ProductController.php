<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $productsQuery = Product::query()
            ->active()
            ->search($request->input('q'))
            ->category($request->input('category'))
            ->minPrice($request->input('min_price'))
            ->maxPrice($request->input('max_price'))
            ->sort($request->input('sort'));

        $products = $productsQuery
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->paginate(12)
            ->withQueryString();

        $categories = Product::query()
            ->active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function show(Product $product)
    {
        if (! $product->is_active) {
            abort(404);
        }

        // Load reviews count and average rating
        $product->loadCount('reviews');
        $product->loadAvg('reviews', 'rating');

        $relatedProductsQuery = Product::query()
            ->active()
            ->whereKeyNot($product->getKey());

        if ($product->category) {
            $relatedProductsQuery->where('category', $product->category);
        }

        $relatedProducts = $relatedProductsQuery
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
