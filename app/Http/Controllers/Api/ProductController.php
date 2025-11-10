<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product; // <-- Import model Product
use Illuminate\Support\Facades\Validator; // <-- Import Validator

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * READ (GET /products) 
     */
    public function index()
    {
        $products = Product::all();
        return response()->json(['data' => $products]);
    }

    /**
     * Store a newly created resource in storage.
     * CREATE (POST /products) 
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'stok' => 'required|integer',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $product = Product::create($request->all());
        return response()->json(['message' => 'Product created', 'data' => $product], 201);
    }

    /**
     * Display the specified resource.
     * READ (GET /products/{id}) 
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        return response()->json(['data' => $product]);
    }

    /**
     * Update the specified resource in storage.
     * UPDATE (PATCH /products/{id}) 
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_produk' => 'string|max:150',
            'deskripsi' => 'string',
            'stok' => 'integer',
            'harga_beli' => 'numeric|min:0',
            'harga_jual' => 'numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $product->update($request->all());
        return response()->json(['message' => 'Product updated', 'data' => $product]);
    }

    /**
     * Remove the specified resource from storage.
     * DELETE (DELETE /products/{id}) 
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->delete();
        return response()->json(['message' => 'Product deleted'], 200);
    }
}