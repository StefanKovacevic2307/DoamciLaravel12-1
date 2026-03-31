<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProducts;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductsController extends Controller
{
    public function create(CreateProducts $request)
    {
        Products::create($request->validate());
        Cache::forget('allProducts');
        return redirect()->back();
    }

    public function flush()
    {
        Cache::forget('allProducts');
        return redirect()->route('/');
    }
}
