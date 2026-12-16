<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Mail\MedecinsAttachmentMail;

class UploadMedecinsController extends Controller
{
    /**
     * Traite l'upload du fichier de médecins et l'envoie par mail à SOGEMAD.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xls,xlsx,txt',
            'email' => 'required|email',
        ]);

        $file = $request->file('file');
        $userEmail = $request->input('email');
        $filename = 'medecins_' . time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('uploads/medecins', $filename);

        try {
            // Envoi du mail via la fonction mail() native PHP
            $to = 'angek473@gmail.com'; // À remplacer par l'adresse SOGEMAD réelle
            $subject = 'Nouveau fichier médecins envoyé via le chat';
            $message = "Un fichier de médecins a été envoyé par : $userEmail\n\nVoir pièce jointe.";
            $separator = md5(time());
            $eol = "\r\n";
            $filename = $file->getClientOriginalName();
            $attachment = chunk_split(base64_encode(file_get_contents(storage_path('app/' . $path))));
            $mime = $file->getMimeType();

            $headers = "From: noreply@sogemadgestion.com" . $eol;
            $headers .= "MIME-Version: 1.0" . $eol;
            $headers .= "Content-Type: multipart/mixed; boundary=\"$separator\"" . $eol . $eol;

            $body = "--$separator" . $eol;
            $body .= "Content-Type: text/plain; charset=\"utf-8\"" . $eol;
            $body .= "Content-Transfer-Encoding: 7bit" . $eol . $eol;
            $body .= $message . $eol;

            $body .= "--$separator" . $eol;
            $body .= "Content-Type: $mime; name=\"$filename\"" . $eol;
            $body .= "Content-Transfer-Encoding: base64" . $eol;
            $body .= "Content-Disposition: attachment; filename=\"$filename\"" . $eol . $eol;
            $body .= $attachment . $eol;
            $body .= "--$separator--";

            $sent = mail($to, $subject, $body, $headers);
            if ($sent) {
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false, 'error' => "Erreur lors de l'envoi du mail (mail PHP)."], 500);
            }
        } catch (\Exception $e) {
            Log::error('Erreur envoi fichier medecins (mail PHP) : ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => "Erreur lors de l'envoi du mail (mail PHP)."], 500);
        }
    }
}
