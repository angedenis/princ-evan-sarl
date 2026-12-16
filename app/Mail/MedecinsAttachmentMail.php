<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MedecinsAttachmentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userEmail;
    public $filepath;
    public $filename;
    public $mime;

    /**
     * Create a new message instance.
     */
    public function __construct($userEmail, $filepath, $filename, $mime)
    {
        $this->userEmail = $userEmail;
        $this->filepath = $filepath;
        $this->filename = $filename;
        $this->mime = $mime;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Nouveau fichier médecins envoyé via le chat')
            ->text('mail.medecins_attachment_plain')
            ->attach($this->filepath, [
                'as' => $this->filename,
                'mime' => $this->mime,
            ]);
    }
}
