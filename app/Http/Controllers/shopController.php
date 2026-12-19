<?php

namespace App\Http\Controllers;


use App\Models\product_category;
use App\Models\product;
use App\Http\Controllers\Controller;
use App\Models\cart_item;
use Illuminate\Http\Request;

class shopController extends Controller
{
    public function index(Request $request)
    {
        // Keep link, live grid and JSON clients on the same ordered result set.
        $request->validate([
            'category' => 'nullable|integer|min:1',
            'q' => 'nullable|string|max:150',
            'sort' => 'nullable|string|in:default,price-asc,price-desc,name',
        ]);
        $query = product::query();
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }
        match ($request->input('sort')) {
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => null,
        };
        $productss = $query->orderBy('id')->get();
        $term = trim((string) $request->input('q'));
        if ($term !== '') {
            $productss = $productss->filter(fn ($product) =>
                mb_stripos((string) $product->name, $term) !== false
                || mb_stripos((string) $product->description, $term) !== false
            )->values();
        }

        if ($request->expectsJson()) {
            return response()->json(['products' => $productss]);
        }
        if ($request->header('X-Catalog-View') === 'grid') {
            return response()->view('client.partials.catalog-grid', compact('productss'))
                ->header('Vary', 'X-Catalog-View, Accept');
        }

        $categories = product_category::orderBy('name')->get();
        $carts = cart_item::latest()->take(2)->get();
        $number = cart_item::all();
        return response()->view('shop', compact('categories', 'carts', 'number', 'productss'))
            ->header('Vary', 'X-Catalog-View, Accept');
    }

    public function singleProduct($id = null)
    {
        $product = $id ? product::find($id) : product::first();

        $categories = product_category::All();

        if (!$product) {
            // Nothing to show yet: fall back to the shop grid instead of a redirect.
            return view('shop', [
                'categories' => $categories,
                'carts' => cart_item::latest()->take(2)->get(),
                'number' => cart_item::All(),
                'productss' => product::All(),
            ]);
        }

        $carts = cart_item::latest()->take(2)->get();
        $number = cart_item::All();

        $related = product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('single-product', compact('product', 'categories', 'carts', 'number', 'related'));
    }

    public function getProductsByCategory($category_id)
    {

        // Retrieve products based on the selected category
        $products = product::where('category_id', $category_id)->get();

        return response()->json(['products' => $products]);
    }
}
