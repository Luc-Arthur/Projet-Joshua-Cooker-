<div class="mt-12 p-6 bg-gray-50 rounded-lg shadow-inner">
    <h3 class="text-xl font-semibold mb-4 text-gray-800">Galerie de l'Événement</h3>

    @if (session()->has('gallery_success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('gallery_success') }}</p>
        </div>
    @endif

    <!-- Formulaire d'upload -->
    <form wire:submit.prevent="savePhotos">
        <div>
            <label for="photos" class="block font-medium text-sm text-gray-700">Ajouter des images</label>
            <input type="file" wire:model="photos" multiple class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 mt-1">
            @error('photos.*') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Indicateur de chargement -->
        <div wire:loading wire:target="photos" class="mt-2 text-sm text-gray-500">Chargement des images...</div>

        <div class="mt-4">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Uploader les images
            </button>
        </div>
    </form>

    <!-- Galerie existante -->
    <div class="mt-8">
        <h4 class="font-semibold text-gray-700">Images actuelles :</h4>
        @if($galleryImages->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mt-4">
                @foreach($galleryImages as $image)
                    <div class="relative group">
                        <img src="{{ asset('storage/' . $image->image_path) }}" class="rounded-lg object-cover aspect-square">
                        <button 
                            wire:click.prevent="deletePhoto({{ $image->id }})"
                            wire:confirm="Êtes-vous sûr de vouloir supprimer cette image ?"
                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full h-6 w-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
                            title="Supprimer l'image"
                        >
                            &times;
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 mt-2">Aucune image dans la galerie pour le moment.</p>
        @endif
    </div>
</div>