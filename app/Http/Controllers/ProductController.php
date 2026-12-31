<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //1. Create function create()->open view product
    public function create()
    {
        $categories = Category::all();
        return view('product.create_product', compact('categories'));
    }
    //2. Create function store()->make product
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);
        Product::create($validatedData);
        return redirect('/products/list')->with('success', 'Product Create Successfully!');
    }
    //3. Create function index()->view list_product
    public function index()
    {
        $products = Product::with('category')->get();
        return view('product.list_product', compact('products'));
    }
    //4. Create function edit()->open view edit_product
    public function edit(int $productid)
    {
        $product = Product::findOrFail($productid);
        $categories = Category::all();
        return view('product.edit_product', compact('product', 'categories'));
    }
    //5. Create function update()->update newproduct
    public function update(Request $request, int $productid)
    {
        $product = Product::findOrFail($productid);
        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname,' . $productid . ',productid',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);
        Product::where('productid', $productid)->update($validatedData);
        return redirect('/products/list')->with('success', 'Product Update Successfully!');
    }
    //6. Create function delete()-> get Form Delete BYID
    public function delete(int $productid)
    {
        $product = Product::findOrFail($productid);
        return view('product.delete_product', compact('product'));
    }
    //7. Create function destroy()->delete product
    public function destroy(int $productid)
    {
        $product = Product::findOrFail($productid);
        $product->delete();
        return redirect('/products/list')->with('success', 'Product Delete Successfully!');
    }
}
