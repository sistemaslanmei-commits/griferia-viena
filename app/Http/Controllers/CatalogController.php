<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'brand'])
            ->where('is_active', true);

        // Buscador por nombre, SKU o descripción corta
        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Filtro por categoría (slug) — incluye subcategorías si es categoría padre
        if ($categorySlug = $request->query('categoria')) {
            $selectedCategory = Category::with('children')
                ->where('slug', $categorySlug)
                ->where('is_active', true)
                ->first();

            if ($selectedCategory) {
                $categoryIds = $selectedCategory->children
                    ->pluck('id')
                    ->push($selectedCategory->id);

                $query->whereIn('category_id', $categoryIds);
            }
        }

        // Filtro por marca (slug)
        if ($brandSlug = $request->query('marca')) {
            $query->whereHas('brand', function ($q) use ($brandSlug): void {
                $q->where('slug', $brandSlug)->where('is_active', true);
            });
        }

        $products = $query
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('catalog.index', compact('products', 'categories', 'brands'));
    }

    public function show(string $slug): View
    {
        $product = Product::with(['category.parent', 'brand'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('catalog.show', compact('product', 'relatedProducts'));
    }
}