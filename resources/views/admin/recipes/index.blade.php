<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des Recettes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Le bouton pour ajouter une nouvelle recette --}}
                    <div class="mb-4 text-right">
                        {{-- On utilise la fonction route() pour générer le lien proprement --}}
                        <a href="{{ route('admin.recipes.create') }}"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Ajouter une Recette
                        </a>
                    </div>

                    {{-- La table qui liste les recettes --}}
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Titre</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    En Vedette ?</th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            {{-- On boucle sur la variable $recipes envoyée par le contrôleur --}}
                            @forelse ($recipes as $recipe)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $recipe->title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $recipe->is_featured ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $recipe->is_featured ? 'Oui' : 'Non' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        {{-- Lien vers la page de modification --}}
                                        <a href="{{ route('admin.recipes.edit', $recipe) }}"
                                            class="text-indigo-600 hover:text-indigo-900">Modifier</a>

                                        {{-- Formulaire pour la suppression --}}
                                        <form action="{{ route('admin.recipes.destroy', $recipe) }}" method="POST"
                                            class="inline-block ml-4">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette recette ?')">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                {{-- Message si aucune recette n'est trouvée --}}
                                <tr>
                                    <td colspan="3" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                        Aucune recette trouvée.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
