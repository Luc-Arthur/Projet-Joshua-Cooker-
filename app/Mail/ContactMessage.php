<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        $subject = $this->data['subject'] ?? 'Nouveau message de contact';

        return $this->subject($subject)
            ->replyTo($this->data['email'], $this->data['name'])
            ->view('emails.contact-message')
            ->with(['data' => $this->data]);
    }
}


