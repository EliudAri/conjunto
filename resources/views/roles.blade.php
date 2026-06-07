<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                
                Gestión de Roles
            </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @include('roles.index')
            </div>
        </div>
    </div>
</x-app-layout>
