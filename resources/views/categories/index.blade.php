<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Category এর তালিকা
            </h2>
            <a href="{{ route('categories.create') }}" class="bg-slate-700 text-white rounded-md px-5 py-2">Create</a> 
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
                                <th class="px-6 py-3 text-left">Category Name</th>
                                <th class="px-6 py-3 text-left" width="180">Status</th>
                                <th class="px-6 py-3 text-center" width="250">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @if ($categories->isNotEmpty())
                            @foreach ($categories as $category)
                                <tr class="boarder-b">
                                <td class="px-6 py-3 text-left">
                                    {{ $category->id }}
                                </td>
                                <td class="px-6 py-3 text-left">
                                    {{ $category->category_name }}
                                </td>
                                <td class="px-6 py-3 text-left">
                                   {{ $category->status ? 'Active' : 'Inactive' }} 
                                </td>
                                <td class="">
                                
                                    <a href="{{ route('categories.edit', $category->id) }}" class="bg-slate-700 text-white rounded-md px-3 py-2 hover:bg-slate-600">Edit</a>
                                    
                                    <form action="{{ route('categories.destroy',$category->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('delete')

                                        <button onclick="return confirm('Are you sure , Want to delete?')" class="bg-red-500 text-white rounded-md px-3 py-2 hover:bg-red-400">Delete</button>
                                    </form>

                                    {{-- <a href="{{ route('categories.destroy',$category->id)}}" class="bg-red-500 text-white rounded-md px-3 py-2 hover:bg-red-400">Delete</a> --}}
                                    <form action="{{ route('categories.status', $category->id ) }}" method="POST" style="display:inline;" >
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn {{ $category->status ? 'btn-success' : 'btn-secondary' }}">
                                            {{ $category->status ? 'Active' : 'Inactive' }}
                                        </button>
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
    </div>
</x-app-layout>