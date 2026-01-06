<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showProducts(Request $request)
    {
        //استدعاء الفنكشن لجلب العنناصر
        $products = Product::getAllProducts();

        //هاي للبحث
        $search = $request->query('search', '');
        if ($search !== '') {
            $products = array_filter($products, function ($p) use ($search) {
                return stripos($p->name, $search) !== false;
            });
        }

        return view('products', [
            'products' => $products,
            'search' => $search
        ]);
    }
}
