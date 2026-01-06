<?php
/*
دكنوره هاد برجع جيسون
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class productapi extends Controller
{
    public function index(Request $request)
    {
        $products = Product::getAllProducts();

        $search = $request->query('search', '');
        if ($search !== '') {
            $products = array_values(array_filter($products, function ($p) use ($search) {
                return stripos($p->name, $search) !== false;
            }));
        } else {
            $products = array_values($products);
        }

        return response()->json([
            'search' => $search,
            'count' => count($products),
            'products' => $products
        ], 200);
    }
}*/