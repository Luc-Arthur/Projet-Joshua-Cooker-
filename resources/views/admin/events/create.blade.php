<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Créer un nouvel Événement
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- On appelle simplement notre composant Livewire ici --}}
            @livewire('admin.events.create-event')
        </div>
    </div>
</x-admin-layout>