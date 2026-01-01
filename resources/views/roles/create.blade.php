<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create Role
            </h2>
            <a href="{{ route('roles.index') }}" class="bg-slate-700 text-white rounded-md px-5 py-3">
                Back
            </a> 
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf

                        <!-- Role Name -->
                        <div class="mb-4">
                            <label class="block mb-2 font-medium">Role Name</label>
                            <input type="text" name="name"
                                   class="w-full rounded border-gray-300"
                                   placeholder="Ex: Admin, Editor">
                        </div>

                        <!-- Permissions -->
                        <div class="mb-4">
                            <label class="block mb-2 font-medium">Permissions</label>

                            <div class="grid grid-cols-4 gap-3">
                                @if($permissions->isNotEmpty())
                                    @foreach($permissions as $permission)
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox"
                                                   name="permission[]"
                                                   value="{{ $permission->name }}"
                                                   class="rounded">
                                            {{ $permission->name }}
                                        </label>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <button class="bg-green-600 text-white px-6 py-2 rounded">
                            Create Role
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
