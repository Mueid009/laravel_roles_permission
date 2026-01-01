<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {

            $products = Product::with('category')->whereNull('deleted_at')->when($request->search,function ($query) use ($request){
                $query->where('name','like','%'.$request->search.'%');
            })->paginate(10);
            
            return view ('products.index',compact('products'));
       
    }
     
    public function create()
    {
        $categories = Category::where('status',1)->get();
        return view ('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'price' => 'required|numeric'
        ]);

        Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price
        ]);

        return redirect()->route('products.index')->with('success','Product Created Successfully');

    }

    public function edit(Product $product)
    {
        $categories = Category::where('status',1)->get();
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        try{
            $request->validate([
                'name' => 'required|string|max:255',
                'category_id'=> 'required|exists:categories,id',
                'price' => 'required|numeric'
            ]);

            $product->update($request->all());

            return redirect()->route('products.index')->with('success','Product Update Successfully');
        } catch (\Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }

    public function destroy( $id)
    {
        $product = Product::find($id);
        $product->delete();
        return back()->with('error','Product Deleted');    
    }

    public function trash()
    {
        $products = Product::onlyTrashed()->paginate(10);
        return view('products.trash', compact('products'));
    }

    public function restore($id)
    {
        try{
            Product::withTrashed()->findOrFail($id)->restore();
            return back()->with('success','Product Restored');
        } catch (\Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }
}