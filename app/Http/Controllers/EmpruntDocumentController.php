<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpruntDocumentController extends Controller
{
    // Affiche le formulaire de modification pour un emprunt donné
    public function edit($idemprunt)
    {
        $emprunt = DB::table('emprunt_doc')->where('idemprunt', $idemprunt)->first();
        if (!$emprunt) {
            return response('Emprunt introuvable', 404);
        }
        return view('ajax._siege.archivage.emprunter_document.form_modification_emprunt', compact('emprunt'));
    }

    // Traite la modification
    public function update(Request $request, $idemprunt)
    {
        $data = $request->only(['delai_emprunt', 'date_retour_prevu']);
        DB::table('emprunt_doc')->where('idemprunt', $idemprunt)->update($data);
        return response()->json(['success' => true]);
    }
}
