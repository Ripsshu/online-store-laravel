<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $products = Product::where('quantity', '>', 0)->latest()->get();
        return view('customers.dashboard', compact('products'));
    }
}