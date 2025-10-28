<?php

namespace App\Livewire;

use App\Mail\ContactMessage;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';
    public string $email = '';
    public ?string $subject = '';
    public string $message = '';

    public string $successMessage = '';

    protected array $rules = [
        'name' => 'required|min:2',
        'email' => 'required|email',
        'message' => 'required|min:5',
    ];

    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        $this->validate();

        // Envoi fictif: on simule l'envoi puis on affiche un message de succès
        $this->successMessage = "Merci pour votre message, je reviens vers vous très vite !";

        $this->reset(['name', 'email', 'subject', 'message']);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
