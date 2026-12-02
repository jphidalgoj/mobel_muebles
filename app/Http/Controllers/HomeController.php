<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('in_stock', true)->orderBy('order')->get();
        $categories = Category::where('is_active', true)->orderBy('order')->get();

        $productsFrontend = $products->map(function ($product) {
            return $product->toFrontendArray();
        })->values();

        $christmasEnabled = \App\Models\Setting::get('christmas_section_enabled', '1') === '1';

        return response()
            ->view('welcome', compact('products', 'categories', 'productsFrontend', 'christmasEnabled'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }
}
