<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('dashboard', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => ['required' , 'min:4' , 'max:20' , 'unique:products,title_ar'],
            'title_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'price' => 'required',
            'discount' => ['required', 'numeric', 'min:5'],
            'quantity' => 'required',
            'status' => ['required', 'in:active,inactive'],
        ], [
            'title_ar.min' => 'رجاءا اكتب العنوان علي الاقل مكون من 4 احرف'
        ]);

        $product = Product::create([
           'title_ar' => $request['title_ar'],
           'title_en' => $request['title_en'],
           'description_ar' => $request['description_ar'],
           'description_en' => $request['description_en'],
           'price' => $request['price'],
           'discount' => $request['discount'],
           'quantity' => $request['quantity'],
           'status' => $request['status'],
           'user_id' => auth()->id(),
        ]);



        return redirect()->route('dashboard')->with('success', 'Product added successfully');
    }

    public function delete(Product $product)
    {
        $product->delete();
        return redirect()->route('dashboard');
    }
}
