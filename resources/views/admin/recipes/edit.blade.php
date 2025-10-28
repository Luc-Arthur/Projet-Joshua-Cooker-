<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la Recette : {{ $recipe->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('admin.recipes.update', $recipe) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH') {{-- Important : On simule une méthode PATCH --}}

                        <!-- Titre -->
                        <div>
                            <label for="title" class="block font-medium text-sm text-gray-700">Titre</label>
                            <input id="title" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" type="text" name="title" value="{{ old('title', $recipe->title) }}" required />
                        </div>

                        <!-- Description -->
                        <div class="mt-4">
                            <label for="description" class="block font-medium text-sm text-gray-700">Description</label>
                            <textarea id="description" name="description" class="block mt-1 w-full rounded-md shadow-sm border-gray-300" rows="4" required>{{ old('description', $recipe->description) }}</textarea>
                        </div>

                        <!-- Image Actuelle -->
                        <div class="mt-4">
                            <label class="block font-medium text-sm text-gray-700">Image actuelle</label>
                            <img src="{{ asset('storage/' . $recipe->image_path) }}" alt="{{ $recipe->title }}" class="mt-2 w-48 h-auto rounded-md">
                        </div>

                        <!-- Changer l'Image -->
                        <div class="mt-4">
                            <label for="image_path" class="block font-medium text-sm text-gray-700">Changer l'image (optionnel)</label>
                            <input id="image_path" class="block mt-1 w-full" type="file" name="image_path" />
                        </div>

                        <!-- En Vedette -->
                        <div class="block mt-4">
                            <label for="is_featured" class="inline-flex items-center">
                                <input id="is_featured" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm" name="is_featured" value="1" {{ old('is_featured', $recipe->is_featured) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-600">Mettre en vedette ?</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Mettre à jour
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>