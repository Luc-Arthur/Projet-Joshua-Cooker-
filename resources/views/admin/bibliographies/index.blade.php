<x-admin-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-cream-white tracking-wide">
                Bibliographie
            </h2>
            <a href="{{ route('admin.bibliographies.create') }}"
                class="px-4 py-2 bg-persil-green text-deep-black font-semibold rounded-lg hover:bg-persil-green/80 transition">
                + Ajouter une Entrée
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-black/40 backdrop-blur-md border border-white/10 rounded-2xl shadow-xl p-6">
                @if (session('success'))
                    <div class="bg-persil-green/20 border border-persil-green text-cream-white px-4 py-3 rounded relative mb-4"
                        role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-transparent">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">
                                Image</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">
                                Titre</th>
                            <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse ($items as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap"><img
                                        src="{{ asset('storage/' . $item->image_path) }}"
                                        class="h-12 w-12 rounded-md object-cover"></td>
                                <td class="px-6 py-4 whitespace-nowrap text-cream-white">{{ $item->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.bibliographies.edit', $item) }}"
                                        class="text-indigo-400 hover:text-indigo-300">Modifier</a>
                                    <form action="{{ route('admin.bibliographies.destroy', $item) }}" method="POST"
                                        class="inline-block ml-4">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300"
                                            onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">Aucune entrée trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>






