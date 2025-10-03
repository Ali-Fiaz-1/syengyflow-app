<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */


     public function __construct()
{
    $this->middleware('permission:product-list')->only(['index', 'show']);
    $this->middleware('permission:product-create')->only(['create', 'store']);
    $this->middleware('permission:product-edit')->only(['edit', 'update']);
    $this->middleware('permission:product-delete')->only(['destroy']);
}

    public function index()
    {
       $product=Product::all();
       return view('products.index',compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'name'=>'required',
            
        ]);
        Product::create($validated);
        return redirect()->route('products.index')->with('success','Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product=Product::findOrFail($id);
        return view('products.show',compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product=Product::findOrFail($id);
        return view('products.edit',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $validated=$request->validate([
            'name'=>'required',
            
        ]);
        $product=Product::findOrFail($id);
       $product->update($validated);
        return redirect()->route('products.index')->with('success','Product created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product=Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success','Product deleted successfully');
    }
}
