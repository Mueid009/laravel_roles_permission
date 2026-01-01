<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Roles এর তালিকা
            </h2>
            <a href="{{ route('roles.create') }}"
               class="bg-slate-700 text-white rounded-md px-5 py-2">
               Create
            </a> 
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-message />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr class="border-b">
                                <th class="px-6 py-3 text-left">No</th>
                                <th class="px-6 py-3 text-left">Name</th>
                                <th class="px-6 py-3 text-left">Permissions</th>
                                <th class="px-6 py-3 text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white">
                            @forelse ($roles as $role)
                                <tr class="border-b">
                                    <td class="px-6 py-3">{{ $role->id }}</td>

                                    <td class="px-6 py-3">{{ $role->name }}</td>

                                    <td class="px-6 py-3">
                                        {{ $role->permissions->pluck('name')->implode(', ') }}
                                    </td>

                                    <td class="px-6 py-3 text-center space-x-2">

                                        <!-- Edit -->
                                        <a href="{{ route('roles.edit',$role->id) }}"
                                           class="bg-blue-600 text-white px-3 py-1 rounded">
                                           Edit
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('roles.destroy',$role->id) }}"
                                              method="POST"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')"
                                                    class="bg-red-600 text-white px-3 py-1 rounded">
                                                Delete
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        No roles found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $roles->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
