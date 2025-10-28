<?php

namespace App\Livewire\Admin\Events;

use App\Models\Event;
use App\Models\EventGallery;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class EventGalleryManager extends Component
{
    use WithFileUploads;

    public Event $event;
    public $photos = []; // Pour stocker les nouveaux fichiers à uploader

    protected $rules = [
        'photos.*' => 'image|max:2048', // Valide chaque photo (max 2MB)
    ];

    // Méthode pour sauvegarder les nouvelles photos
    public function savePhotos()
    {
        $this->validate();

        foreach ($this->photos as $photo) {
            // On stocke l'image et on sauvegarde le chemin en base de données
            $path = $photo->store('event_galleries', 'public');
            $this->event->galleryImages()->create(['image_path' => $path]);
        }

        // On vide le champ d'upload et on affiche un message
        $this->photos = [];
        session()->flash('gallery_success', 'Images ajoutées à la galerie avec succès !');
    }

    // Méthode pour supprimer une photo
    public function deletePhoto($photoId)
    {
        $photo = EventGallery::find($photoId);
        if ($photo) {
            // On supprime le fichier physique
            Storage::disk('public')->delete($photo->image_path);
            // On supprime l'entrée en base de données
            $photo->delete();
            session()->flash('gallery_success', 'Image supprimée de la galerie.');
        }
    }

    public function render()
    {
        // On recharge les images de la galerie pour que la vue soit toujours à jour
        $galleryImages = $this->event->galleryImages()->get();

        return view('livewire.admin.events.event-gallery-manager', [
            'galleryImages' => $galleryImages
        ]);
    }
}
