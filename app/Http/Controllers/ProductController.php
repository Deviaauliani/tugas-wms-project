<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function index()
    {
        $products = Product::orderBy('sku')->get();
        return view('products.index', compact('products'));
    }



    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $lastProduct = Product::orderBy('sku', 'desc')->first();
        if ($lastProduct) {
            $num = (int) str_replace('WID-', '', $lastProduct->sku);
            $nextNum = $num + 1;
        } else {
            $nextNum = 1;
        }
        $newSku = 'WID-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        Product::create([
            'sku' => $newSku,
            'name' => $request->name,
            'stock' => $request->stock,
            'description' => $request->description,
        ]);
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($sku)
    {
        $product = Product::findOrFail($sku);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $sku)
    {
        $request->validate([
            'name' => 'required|string',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $product = Product::findOrFail($sku);

        $product->update([
            'name' => $request->name,
            'stock' => $request->stock,
            'description' => $request->description,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($sku)
    {
        $product = Product::findOrFail($sku);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

}
