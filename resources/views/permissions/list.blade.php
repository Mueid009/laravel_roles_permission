<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Permissions এর তালিকা
            </h2>
            <a href="{{ route('permissions.create') }}" class="bg-slate-700 text-white rounded-md px-5 py-2">Create</a> 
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
                                <th class="px-6 py-3 text-left">Name</th>
                                <th class="px-6 py-3 text-left" width="180">Created</th>
                                <th class="px-6 py-3 text-center" width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @if ($permissions->isNotEmpty())
                            @foreach ($permissions as $permission)
                                <tr class="boarder-b">
                                <td class="px-6 py-3 text-left">
                                    {{ $permission->id }}
                                </td>
                                <td class="px-6 py-3 text-left">
                                    {{ $permission->name }}
                                </td>
                                <td class="px-6 py-3 text-left">
                                    {{ \Carbon\Carbon::parse($permission->created_at)->format('d M, Y') }}
                                </td>
                                <td class="">
                                    <a href="{{ route('permissions.edit',  ['id' => $permission->id]) }}" class="bg-slate-700 text-white rounded-md px-3 py-2 hover:bg-slate-600">Edit</a>
                                    
                                    <form action="{{ route('permissions.destroy',$permission->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('delete')

                                        <button onclick="return confirm('Are you Sure , Want to Delete ?')" class="bg-red-500 text-white rounded-md px-3 py-2 hover:bg-red-400">Delete</button>

                                    </form>
                                    
                                </td>
                            </tr>

                            @endforeach
                            @endif
                            
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">
                 {{ $permissions->links() }}
            </div>
            
        </div>
    </div>
</x-app-layout>


