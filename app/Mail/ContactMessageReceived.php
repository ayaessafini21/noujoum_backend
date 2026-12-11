<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Sender;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(private Sender $sender)
    {
        $this->sender->loadMissing('personne');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name')
            ),
            replyTo: [
                new Address(
                    $this->sender->personne->email,
                    $this->sender->personne->full_name
                ),
            ],
            subject: $this->sender->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $data = [
            'full_name' => $this->sender->personne->full_name,
            'email' => $this->sender->personne->email,
            'body' => $this->sender->message,
        ];

        if (filled($this->sender->category)) {
            $data['category'] = $this->sender->category;
        }

        if (filled($this->sender->other_profile)) {
            $data['other_profile'] = $this->sender->other_profile;
        }

        return new Content(
            view: 'contact-message',
            with: $data,
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
