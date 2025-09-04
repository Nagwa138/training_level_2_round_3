<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('dashboard', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
            try {

                $imageUrl = null;

                if($request->hasFile('image')){
                    $imageUrl = $request->file('image')->storeAs('users/products', time() . Str::random(5) . '.'  . $request->file('image')->extension() ,'public');
                }

                $product = Product::create([
                    'title_ar' => $request['title_ar'],
                    'title_en' =>  $request['title_en'],
                    'description_ar' => $request['description_ar'],
                    'description_en' => $request['description_en'],
                    'price' => $request['price'],
                    'discount' => $request['discount'],
                    'quantity' => $request['quantity'],
                    'status' => $request['status'],
                    'user_id' => auth()->id(),
                    'image_url' => $imageUrl
                ]);

                $product->categories()->attach($request['categories']);


                return redirect()->route('dashboard')->with('success', 'Product added successfully');

            } catch (\Throwable $th) {
            // code
            // Mail

                dd($th);

            Log::error($th);

            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }


    public function update(ProductRequest $request, Product $product)
    {

//        try {

            $imageUrl =  $product->image_url ?? null;

            // if has image - delete from storage - upload new image  - link store to database
            if($request->hasFile('image')){

                if($product->image_url) {
                    // delete storage
                    if (Storage::disk('public')->fileExists($product->image_url)) Storage::disk('public')->delete($product->image_url);
                }

                $imageUrl = $request->file('image')->storeAs('users/products', time() . Str::random(5) . '.'  . $request->file('image')->extension() ,'public');
            }

            $product->update([
                'title_ar' => $request['title_ar'],
                'title_en' =>  $request['title_en'],
                'description_ar' => $request['description_ar'],
                'description_en' => $request['description_en'],
                'price' => $request['price'],
                'discount' => $request['discount'],
                'quantity' => $request['quantity'],
                'status' => $request['status'],
                'image_url' => $imageUrl
            ]);

            $product->categories()->sync($request['categories']);

            return redirect()->route('dashboard')->with('success', 'Product updated successfully');

//        } catch (\Throwable $th) {
//            // code
//            // Mail
//
//            dd($th);
//
//            Log::error($th);
//
//            return redirect()->back()->with('error', 'Something went wrong');
//        }
    }


    public function delete(Product $product)
    {
        $product->delete();
        return redirect()->route('dashboard');
    }
}
