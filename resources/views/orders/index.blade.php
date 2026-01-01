<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Order এর তালিকা
            </h2>
            {{-- <a href="{{ route('orders.trash') }}" class="btn btn-warning mb-2">Deleted Orders</a>  --}}
            <a href="{{ route('orders.create') }}" class="bg-slate-700 text-white rounded-md px-5 py-2">Create</a>
        </div>
        
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-message></x-message>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr class="boarder-b">
                                <th class="px-6 py-3 text-left" width="60">#</th>
                                <th class="px-6 py-3 text-left">Order No</th>
                                <th class="px-6 py-3 text-left">Customer Name</th>
                                <th class="px-6 py-3 text-left">Address</th>
                                <th class="px-6 py-3 text-left">Order Date</th>
                                <th class="px-6 py-3 text-left">Products</th>
                                <th class="px-6 py-3 text-left">Total Amount</th>
                                <th class="px-6 py-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @if ($orders->isNotEmpty())
                            @foreach ($orders as $order)
                                <tr class="boarder-b">

                                    <td class="px-6 py-3 text-left">{{ $order->id }}</td>

                                    <td class="px-6 py-3 text-left">{{ $order->order_no }}</td>

                                    <td class="px-6 py-3 text-left">{{ $order->customer_name }}</td>

                                    <td>{{ $order->address }}</td>

                                    <td>{{ $order->order_date }}</td>

                                    <td>
                                        @foreach( $order->products as $product)
                                            <span class="badge bg-info">
                                                {{ $product->name }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>
                                            <span class="badge bg-success">
                                                ৳{{ $order->total_amount }}
                                            </span>
                                    </td>


                                    <td class="">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-warning">view</a>
                                       <a href="{{ route('orders.edit',$order->id) }}"
                                        class="btn btn-info btn-sm">Edit</a>

                                        <form action="{{ route('orders.destroy',$order->id) }}"
                                            method="POST" style="display:inline"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                            
                                        </form>
                                    </td>
                            </tr>

                            @endforeach
                            @endif
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        {{-- <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div> --}}
    </div>
    
</x-app-layout>