<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::with('category')->get();
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Using method POST-> Create Products
        $validateData=$request->validate([
            'productname'=>'required|string|max:255',
            'price'=>'required|numeric|min:0',
            'quantity'=>'required|integer|min:0',
            'description'=>'nullable|string',
            'catid'=>'required|exists:categories,categoryid',
        ]);
        $products = Product::create($validateData);
        return response()->json([
            'success' => true,
            'message'=> 'Product Create Successfully',
            'data' => $products
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Using Get -> get product by id
        $products = Product::with('category')
            ->where('productid', $id)->firstOrFail();
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Using method PUT -> Modify product data
        $products = Product::where('productid', $id) -> firstOrFail();
        $validateData = $request -> validate([
            'productname' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'sometimes|exists:categories,categoryid'
        ]);
        $products -> update($validateData);
        return response() -> json([
            'success' => true,
            'message' => 'Product Update Successfully!',
            'data' => $products -> load('category')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //Using method DELETE -> delete product
        $products = product :: where('productid', $id) -> firstOrFail();
        $products -> delete();
        return response() -> json([
            'soccess' => true,
            'message' => 'Product Delete Successfully!',
            'data' => $products -> load('category')
        ]);
    }
    public function search(Request $request){
        $request -> validate([
            'productname' => 'required|string|max:255'
        ]);
        $products = product :: where('productname', 'LIKE',
            '%' .$request -> productname. '%'
        ) -> get();
        return response() -> json([
            'success' => true,
            'message' => "Product Search Successfully!",
            'data' => $products
        ]);
    }
}
