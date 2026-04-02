<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function buy(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        /** @var User|null $customer */
        $customer = Auth::user();

        if (!$customer) {
            return redirect()->route('login');
        }

        if ($customer->role !== 'Customer') {
            abort(403, 'Only customers can purchase products.');
        }

        $qty = (int) $request->quantity;

        if ($product->quantity < $qty) {
            return back()->with('error', 'Insufficient stock!');
        }

        $total = $product->price * $qty;

        if ($customer->credit < $total) {
            return back()->with('error', 'Insufficient Credit!');
        }

        DB::transaction(function () use ($customer, $product, $qty, $total) {
            $customer->credit -= $total;
            $customer->save();

            $product->quantity -= $qty;
            $product->save();

            Purchase::create([
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'total_price' => $total,
            ]);
        });

        return back()->with('success', 'Purchase successful!');
    }

    public function history()
    {
        /** @var User|null $customer */
        $customer = Auth::user();

        if (!$customer) {
            return redirect()->route('login');
        }

        $purchases = Purchase::with('product')
            ->where('user_id', $customer->id)
            ->latest()
            ->get();

        return view('customers.history', compact('purchases'));
    }
}