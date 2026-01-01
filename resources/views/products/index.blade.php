<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Product এর তালিকা
            </h2>
            <div class="">
                <form method="GET" action="{{ route('products.index') }}" class="mb-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search Product" class="border-gray-300 shadow-sm w-1/2 rounded-lg ">
                    <button class="btn btn-primary">Search</button>
                </form>  
                <a href="{{ route('products.trash') }}" class="btn btn-warning mb-2">Deleted Products</a>
                <a href="{{ route('products.create') }}" class="bg-slate-700 text-white rounded-md px-5 py-2 w-10 ">Create</a>
            </div>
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
                                <th class="px-6 py-3 text-left" width="60">No</th>
                                <th class="px-6 py-3 text-left">Product Name</th>
                                <th class="px-6 py-3 text-left" width="180">Category</th>
                                <th class="px-6 py-3 text-left" width="180">Price</th>
                                <th class="px-6 py-3 text-center" width="250">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @if ($products->isNotEmpty())
                            @foreach ($products as $product)
                                <tr class="boarder-b">
                                    <td class="px-6 py-3 text-left">
                                        {{ $product->id }}
                                    </td>
                                    <td class="px-6 py-3 text-left">
                                        {{ $product->name }}
                                    </td>
                                    <td class="px-6 py-3 text-left">
                                    {{  $product->category->category_name }} 
                                    </td>
                                    <td>{{ $product->price }}</td>
                                    <td class="">
                                       <a href="{{ route('products.edit',$product->id) }}"
                                        class="btn btn-sm btn-primary">Edit</a>

                                        <form action="{{ route('products.destroy',$product->id) }}"
                                            method="POST" style="display:inline"
                                            onsubmit="return confirm('Are you sure . You want to Delete?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Delete</button>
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
        
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    </div>
    
</x-app-layout>

  {{-- <form method="GET" action="{{ route('products.index') }}" class="mb-3">
        <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Search Product" class="form-control w-25 d-inline">
        <button class="btn btn-primary">Search</button>
    </form> --}}
            
