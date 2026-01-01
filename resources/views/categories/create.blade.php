<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Category/Create
            </h2>
            <a href="{{ route('categories.index') }}" class="bg-slate-700 text-white rounded-md px-5 py-3">Back</a> 
        </div>
    </x-slot>

<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div>
                            <div class="my-3">
                                <div class="div-3 mb-4">
                                    <label for="" class="text-lg font-medium">Name</label>
                                    <input type="text" class="border-gray-300 shadow-sm w-1/2 rounded-lg" placeholder="Enter Category name" 
                                        name="category_name" value="{{ old('category_name') }}">
                                </div>

                                <div class="div-3 ">
                                    <label>Status</label>
                                    <select name="status" class="form-control border-gray-300 shadow-sm w-1/2 rounded-lg">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                                
                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <button class="bg-slate-700 text-white rounded-md px-5 py-3 " type="submit">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
 </x-app-layout>  
