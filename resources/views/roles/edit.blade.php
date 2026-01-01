<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Role Edit
            </h2>
            <a href="{{ route('roles.index') }}"
               class="bg-slate-700 text-white rounded-md px-5 py-2">
               Back
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('roles.update',$role->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Role Name -->
                        <div class="mb-4">
                            <label class="block mb-2 font-medium">Role Name</label>
                            <input type="text"
                                   name="name"
                                   value="{{ $role->name }}"
                                   class="w-full rounded border-gray-300">
                        </div>

                        <!-- Permissions -->
                        <div class="mb-4">
                            <label class="block mb-2 font-medium">Permissions</label>

                            <div class="grid grid-cols-4 gap-3">
                                @foreach ($permissions as $permission)
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox"
                                               name="permission[]"
                                               value="{{ $permission->name }}"
                                               {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                        {{ $permission->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button class="bg-green-600 text-white px-6 py-2 rounded">
                            Update
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
