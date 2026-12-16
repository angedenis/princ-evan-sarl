<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\All_model;
use App\Models\admin_model;
use App\Models\User;
use App\Http\Controllers\Createurs;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cookie;
use Notification;
use GuzzleHttp\Client;
use PDF;

class soins_dentaires extends Controller
{
    public function verification_matricule(Request $req)
    {
        $all_model = new All_model();
        $matricule = $page_data['matricule'] = $req->input('matricule');
        $menu = $req->input('menu') ?? "";

        $page_data['bandeau'] = "Informations de l'assuré";
        $type = 'imagesogemad';
        $id = ucwords($matricule);
        // $page_data['image_link'] = $admin_model->get_image_url($type, $id);
        $page_data['image_link'] = "public/uploads/default.png";

        if($menu == 'demande_soins_dentaires')
        {
            $page_data['liste_soins_dentaire'] = $all_model->get_table('liste_soins_dentaire');
            return view('ajax/soins_dentaires/demande_soins_dentaires/resultat_recherche_assure', $page_data);
        }
    }
}