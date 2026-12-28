<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $settings = Setting::first();
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();
        $featuredProducts = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(8)
            ->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('sort_order')->take(4)->get();

        return view('pages.home', compact(
            'settings',
            'categories',
            'featuredProducts',
            'brands',
            'services'
        ));
    }

    public function about(): View
    {
        $settings = Setting::first();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.about', compact('settings', 'services'));
    }

    public function contact(): View
    {
        $settings = Setting::first();

        return view('pages.contact', compact('settings'));
    }
}