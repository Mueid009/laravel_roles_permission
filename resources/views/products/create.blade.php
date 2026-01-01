<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Product/Create
            </h2>
            <a href="{{ route('products.index') }}" class="bg-slate-700 text-white rounded-md px-5 py-3">Back</a> 
        </div>
    </x-slot>

<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf

                        <div>
                            <div class="my-3">

                                <div class="div-3">
                                    <label for="" class="text-lg font-medium mr-5">Product Name</label>
                                    <input type="text" class="border-gray-300 shadow-sm w-1/2 rounded-lg" placeholder="Enter Product name" 
                                            name="name" value="{{ old('name') }}">
                                </div>

                                <div class="div-3 mb-3 mt-3">
                                    <label class="text-lg font-medium mr-5">Category</label>
                                    <select name="category_id" class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                        <option value="">-- Select Category --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">
                                                {{ $category->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="div-3">
                                    
                                    <label class="text-lg font-medium mr-5">Price</label>
                                    <input type="number" name="price" step="0.10" class=" border-gray-300 shadow-sm w-1/2 rounded-lg">
                                </div>
                            
                                
                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <button class="bg-slate-700 text-white rounded-md px-5 py-3" type="submit">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
 </x-app-layout>  