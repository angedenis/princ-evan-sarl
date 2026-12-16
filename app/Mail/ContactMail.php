<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ContactMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $contenu;
    public $pdfPath; // Ajout du chemin du fichier PDF
    public $objet;
    public function __construct($contenu, $pdfPath = null, $objet = '')
    {
        
        $this->contenu = $contenu;
        $this->pdfPath = $pdfPath;
        $this->objet = $objet;
    }

    public function build()
    {
        app('mail.manager')->purge('smtp');
        $email = $this->subject($this->objet)
                      ->view('mail.contact-mail');
                      
        if($this->pdfPath)
        {
            $email->attach($this->pdfPath, [
                'as' => 'Bordereau.pdf', // Nom du fichier dans l'email
                'mime' => 'application/pdf'
            ]);
        }
        return $email;
    }
}