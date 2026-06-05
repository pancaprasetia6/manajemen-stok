<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function stockInForm()
    {
        $products = Product::all();
        return view('employee.stock_in', compact('products'));
    }

    public function stockOutForm()
    {
        $products = Product::all();
        return view('employee.stock_out', compact('products'));
    }

    public function updateStock(Request $request, $type)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($type === 'out' && $product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $product->updateStock(
            $request->quantity,
            $type,
            Auth::id(),
            $request->description
        );

        $message = $type === 'in' ? 'Barang masuk berhasil ditambahkan' : 'Barang keluar berhasil diproses';
        return redirect()->route('employee.dashboard')->with('success', $message);
    }

    public function updateStockAjax(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'new_stock' => 'required|integer|min:0'
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = abs($request->new_stock - $product->stock);
        $type = $request->new_stock > $product->stock ? 'in' : 'out';
        
        $product->updateStock(
            $quantity,
            $type,
            Auth::id(),
            'Update stok manual oleh ' . Auth::user()->name
        );

        return response()->json(['success' => true, 'new_stock' => $product->fresh()->stock]);
    }
} 