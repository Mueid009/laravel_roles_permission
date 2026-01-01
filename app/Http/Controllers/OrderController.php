<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        try {
            // $orders = Order::latest()->get();
            $orders = order::paginate(10);
            return view('orders.index', compact('orders'));
        } catch (\Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }

    public function create()
    {
        $products= Product::all();
        return view('orders.create', compact('products'));
    }
    public function show()
    {
        $orders= Order::all();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'customer_name' => 'required|string|max:255',
                'address' => 'required|string',
                'order_date' => 'required|date',
                'products' => 'required|array',
                'products.*' => 'exists:products,id',
                'total_amount' => 'required|numeric'
            ]);

            $orderNo = 'ORD-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT);

            $order=Order::create([
                'order_no' => $orderNo,
                'customer_name' => $request->customer_name,
                'address' => $request->address,
                'order_date' => $request->order_date,
                'total_amount' => $request->total_amount
            ]);

            $order->products()->attach($request->products);

            return redirect()->route('orders.index')
                ->with('success','Order Created Successfully');

        } catch (\Exception $e) {
        //    dd($e->getMessage());
            return back()->with('error',$e->getMessage());
        }
    }

    public function edit(Order $order)
    {
        $products = Product::all();
        return view('orders.edit', compact('order','products'));
    }

    public function update(Request $request, Order $order)
    {
        try {
            $request->validate([
                'customer_name' => 'required|string|max:255',
                'address' => 'required|string',
                'order_date' => 'required|date',
                'products' => 'required|array',
                'products*' => 'exists:products,id',
                'total_amount' => 'required|numeric'
            ]);

            $order->update($request->only([
                'customer_name',
                'address',
                'order_date',
                'total_amount'
            ]));

            $order->products()->sync($request->products);

            return redirect()->route('orders.index')
                ->with('success','Order Updated Successfully');

        } catch (\Exception $e) {
            // return back()->with('error',$e->getMessage());
            dd($e->getMessage());
        }
    }

    public function destroy(Order $order)
    {
        try {
            $order->delete();
            return redirect()->route('orders.index')
                ->with('success','Order Deleted Successfully');
        } catch (\Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }

    
}
