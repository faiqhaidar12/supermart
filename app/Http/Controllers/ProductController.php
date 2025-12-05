<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // show only stock > 0
        $perPage = 5;
        $products = Product::where('stock', '>', 0)->paginate($perPage);

        return response()->json($products);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        $name = trim($request->name);
        $parts = preg_split('/\s+/', $name);
        if (count($parts) == 1) {
            $letters = strtoupper(substr($parts[0], 0, 2));
        } else {
            $letters = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        }

        $last = Product::where('code', 'like', $letters . '%')
            ->orderBy('id', 'desc')->first();

        if ($last) {
            $num = intval(substr($last->code, 2)) + 1;
        } else {
            $num = 1;
        }
        $code = $letters . str_pad($num, 3, '0', STR_PAD_LEFT);

        $image = $request->file('image');
        $ext = $image->getClientOriginalExtension();
        $filename = $code . '.' . $ext;

        $publicDir = public_path('products');
        if (!is_dir($publicDir)) {
            @mkdir($publicDir, 0755, true);
        }
        $image->move($publicDir, $filename);

        $product = Product::create([
            'name' => $name,
            'code' => $code,
            'price' => $request->price,
            'stock' => $request->stock,
            'image_path' => 'products/' . $filename,
        ]);

        return response()->json($product, 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
