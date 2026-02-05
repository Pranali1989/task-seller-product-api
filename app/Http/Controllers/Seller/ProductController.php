<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    //
    public function index()
    {
        $seller = auth('seller')->user();

        $products = \App\Models\Product::with('brands')
            ->where('seller_id', $seller->id)
            ->paginate(10);

        return response()->json($products);
    }
    public function store(Request $request)
    {
        $seller = Auth::guard('seller')->user();

        if (!$seller) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'brands' => 'required|array|min:1',
            'brands.*.brand_name' => 'required|string',
            'brands.*.detail' => 'nullable|string',
            'brands.*.price' => 'required|numeric'
        ]);

        $product = Product::create([
            'seller_id' => $seller->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null
        ]);

        foreach ($validated['brands'] as $brand) {
            Brand::create([
                'product_id' => $product->id,
                'brand_name' => $brand['brand_name'],
                'detail' => $brand['detail'] ?? null,
                'price' => $brand['price']
            ]);
        }

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->load('brands')
        ], 201);
    }

    public function destroy($id)
{
    $seller = auth('seller')->user();

    $product = \App\Models\Product::where('id', $id)
        ->where('seller_id', $seller->id)
        ->first();

    if (!$product) {
        return response()->json([
            'message' => 'Product not found or unauthorized'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'message' => 'Product deleted successfully'
    ]);
}

public function viewPdf($id)
{
    $seller = auth('seller')->user();

    $product = \App\Models\Product::with('brands')
        ->where('id', $id)
        ->where('seller_id', $seller->id)
        ->first();

    if (!$product) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $totalPrice = $product->brands->sum('price');

    $pdf = Pdf::loadView('pdf.product', [
        'product' => $product,
        'totalPrice' => $totalPrice
    ]);

    return $pdf->stream('product.pdf');
}
}
