<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Product/Trash
            </h2>
            <a href="{{ route('products.index') }}" class="bg-slate-700 text-white rounded-md px-5 py-3">Back</a> 
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <table class="w-full">
                        <tr class="boarder-b">
                            <th class="px-6 py-3 text-left" width="60">No</th>
                            <th class="px-6 py-3 text-left">Name</th>
                            <th class="px-6 py-3 text-center" width="250">Action</th>
                        </tr>
                        
                        <tbody>
                            @if ($products->isNotEmpty())
                            @foreach ($products as $product)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->name }}</td>
                                <td>
                                    <a href="{{  route('products.restore', $product->id) }}" class="btn btn-success btn-sm">Restore</a>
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
            {{ $products -> links() }}
        </div>
    </div>
 </x-app-layout> 