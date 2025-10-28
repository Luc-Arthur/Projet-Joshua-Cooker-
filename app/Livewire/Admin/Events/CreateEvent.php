<?php

namespace App\Livewire\Admin\Events;

use App\Models\Event;
use App\Models\EventSchedule;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateEvent extends Component
{
    use WithFileUploads; // Trait pour gérer les uploads de fichiers

    // Propriétés pour les informations générales de l'événement
    public $title;
    public $description;
    public $organizers;
    public $sponsors;
    public $main_image_path;

    // Propriété pour stocker les lignes du programme
    public $schedules = [];

    // Règles de validation
    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'main_image_path' => 'required|image|max:2048', // 2MB Max
        'organizers' => 'nullable|string',
        'sponsors' => 'nullable|string',
        'schedules' => 'required|array|min:1',
        'schedules.*.title' => 'required|string',
        'schedules.*.date' => 'required|date',
        'schedules.*.location_name' => 'required|string',
        'schedules.*.price_info' => 'nullable|string',
    ];

    public function mount()
    {
        // On initialise avec une première ligne de programme vide
        $this->addSchedule();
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
    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                // 1. Sauvegarder l'image principale
                $imagePath = $this->main_image_path->store('events', 'public');

                // 2. Créer l'événement principal
                $event = Event::create([
                    'title' => $this->title,
                    'description' => $this->description,
                    'organizers' => $this->organizers,
                    'sponsors' => $this->sponsors,
                    'main_image_path' => $imagePath,
                ]);

                // 3. Créer chaque ligne du programme en la liant à l'événement
                foreach ($this->schedules as $scheduleData) {
                    $event->schedules()->create($scheduleData);
                }
            });

            session()->flash('success', 'Événement créé avec succès !');
            return redirect()->route('admin.events.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Une erreur est survenue lors de la création de l\'événement.');
        }
    }

    public function render()
    {
        return view('livewire.admin.events.create-event');
    }
}
