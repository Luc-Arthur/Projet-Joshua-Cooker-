<x-admin-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-cream-white tracking-wide">Modifier l’Entrée</h2>
            <a href="{{ route('admin.bibliographies.index') }}"
                class="text-sm text-gray-300 hover:text-white transition">&larr; Retour</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-black/40 backdrop-blur-md border border-white/10 rounded-2xl shadow-xl p-8">
                <form method="POST" action="{{ route('admin.bibliographies.update', $item) }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300">Titre</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $item->title) }}"
                            class="mt-1 block w-full bg-white/5 border-white/10 rounded-md shadow-sm text-cream-white"
                            required>
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300">Description</label>
                        <textarea name="description" id="description" rows="3"
                            class="mt-1 block w-full bg-white/5 border-white/10 rounded-md shadow-sm text-cream-white" required>{{ old('description', $item->description) }}</textarea>
                    </div>
                    <div class="mt-4">
                        <label class="block font-medium text-sm text-gray-300">Image actuelle</label>
                        <img src="{{ asset('storage/' . $item->image_path) }}" class="mt-2 h-32 w-auto rounded-md">
                    </div>
                    <div>
                        <label for="image_path" class="block text-sm font-medium text-gray-300">Changer l'image
                            (optionnel)</label>
                        <input type="file" name="image_path" id="image_path"
                            class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-persil-green file:text-deep-black hover:file:bg-persil-green/80">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-6 py-2 bg-persil-green text-deep-black font-semibold rounded-lg hover:bg-persil-green/80 transition">Mettre
                            à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>






