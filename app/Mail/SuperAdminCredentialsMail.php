<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuperAdminCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nom;
    public $prenoms;
    public $email;
    public $password;
    public $role;
    public $loginUrl;

    /**
     * Create a new message instance.
     */
    public function __construct($nom, $prenoms, $email, $password, $role)
    {
        $this->nom = $nom;
        $this->prenoms = $prenoms;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->loginUrl = route('super-admin.login');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vos identifiants Super Admin - Toute Location',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.super-admin-credentials',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
