<?php

namespace App\Livewire\Admin\Events;

use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditEvent extends Component
{
    use WithFileUploads;

    public Event $event; // On injecte le modèle Event directement

    // Propriétés pour les informations générales
    public $title;
    public $description;
    public $organizers;
    public $sponsors;
    public $main_image_path; // Pour la nouvelle image
    public $status;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        // La nouvelle image est optionnelle ('nullable'), mais si elle est présente,
        // elle doit être une image valide.
        'main_image_path' => 'nullable|image|max:2048',
        'organizers' => 'nullable|string',
        'sponsors' => 'nullable|string',
        'status' => 'required|string|in:upcoming,past,cancelled',
        'schedules' => 'required|array|min:1',
        'schedules.*.title' => 'required|string',
        'schedules.*.date' => 'required|date',
        'schedules.*.location_name' => 'required|string',
        'schedules.*.price_info' => 'nullable|string',
    ];

    // Propriété pour stocker les lignes du programme
    public $schedules = [];

    // On charge les données existantes au montage du composant
    public function mount(Event $event)
    {
        $this->event = $event;
        $this->title = $event->title;
        $this->description = $event->description;
        $this->organizers = $event->organizers;
        $this->sponsors = $event->sponsors;
        $this->status = $event->status;

        // On charge les schedules existants dans notre tableau
        $this->schedules = $event->schedules->toArray();
    }

    // Méthode pour ajouter une ligne de programme vide
    public function addSchedule()
    {
        $this->schedules[] = ['title' => '', 'date' => '', 'location_name' => '', 'price_info' => ''];
    }

    // Méthode pour supprimer une ligne de programme
    public function removeSchedule($index)
    {
        unset($this->schedules[$index]);
        $this->schedules = array_values($this->schedules); // Ré-indexer le tableau
    }

    // Méthode principale pour sauvegarder l'événement et son programme
    // public function save()
    // {
    //     $this->validate();

    //     try {
    //         DB::transaction(function () {
    //             // 1. Sauvegarder l'image principale
    //             $imagePath = $this->main_image_path->store('events', 'public');

    //             // 2. Créer l'événement principal
    //             $event = Event::create([
    //                 'title' => $this->title,
    //                 'description' => $this->description,
    //                 'organizers' => $this->organizers,
    //                 'sponsors' => $this->sponsors,
    //                 'main_image_path' => $imagePath,
    //             ]);

    //             // 3. Créer chaque ligne du programme en la liant à l'événement
    //             foreach ($this->schedules as $scheduleData) {
    //                 $event->schedules()->create($scheduleData);
    //             }
    //         });

    //         session()->flash('success', 'Événement créé avec succès !');
    //         return redirect()->route('admin.events.index');
    //     } catch (\Exception $e) {
    //         session()->flash('error', 'Une erreur est survenue lors de la création de l\'événement.');
    //     }
    // }

    public function update()
    {
        $this->validate(); 

        try {
            DB::transaction(function () {
                $imageData = ['main_image_path' => $this->event->main_image_path];

                // Gérer l'upload si une nouvelle image est fournie
                if ($this->main_image_path) {
                    Storage::disk('public')->delete($this->event->main_image_path); // Supprimer l'ancienne
                    $imageData['main_image_path'] = $this->main_image_path->store('events', 'public');
                }

                // Mettre à jour l'événement principal
                $this->event->update(array_merge([
                    'title' => $this->title,
                    'description' => $this->description,
                    'organizers' => $this->organizers,
                    'sponsors' => $this->sponsors,
                    'status' => $this->status,
                ], $imageData));

                // Synchroniser les schedules (supprimer les anciens, ajouter les nouveaux)
                $this->event->schedules()->delete();
                foreach ($this->schedules as $scheduleData) {
                    $this->event->schedules()->create($scheduleData);
                }
            });

            session()->flash('success', 'Événement mis à jour avec succès !');
            return redirect()->route('admin.events.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Une erreur est survenue.');
        }
    }

    public function render()
    {
        return view('livewire.admin.events.edit-event');
    }
}
