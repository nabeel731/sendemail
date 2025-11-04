<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Contact;

class ContactusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

   
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📬 New Message from ' . $this->contact->name,
        );
    }

    
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contactus',
            with: [
                'name' => $this->contact->name,
                'email' => $this->contact->email,
                'subject' => $this->contact->subject,
                'userMessage' => $this->contact->message,
            ],
        );
    }

    
    public function attachments(): array
    {
        return [];
    }
}
