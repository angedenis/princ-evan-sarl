<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Adherent extends Model
{
    protected $table = 'adherent';

    protected $fillable = [
        'matricule', 'codbanq', 'codcom', 'polrempl', 'numfam', 'numembr', 'numcart', 'nom', 'prenoms', 'nomassure', 'datenais', 'profession', 'residence', 'sexe', 'codefiliation', 'codguich', 'numcptbanq', 'clerib', 'preleve', 'tel', 'primbase', 'primeprelve', 'matprel', 'dateincorp', 'datret', 'datecrea', 'prebanc', 'replik', 'email', 'datadh', 'carte', 'certificat', 'depotcertif', 'tutelle', 'depotutel', 'suspendu', 'lieunaiss', 'codprod', 'dateditioncarte', 'montmaj', 'dateremisecarte', 'datesuspend', 'plafpharmacie', 'montmajautre', 'motifmajor', 'indivaccid', 'primeindivaccid', 'dateincorpindivaccid', 'cartedesactive', 'datecartedesactive', 'patho_chronique', 'accord_patho', 'date_debut_patho', 'date_fin_patho', 'user_liaison_patho', 'taux_majoration', 'motif_suspension', 'motif_retrait', 'type_tarif', 'majoration_acpci', 'status', 'mode_paiement', 'retire', 'plafannuelpharm', 'enrolement_cnam', 'matricule_cnam', 'confort', 'matricule_confort', 'plafond_mensuel_fam', 'plafond_annuel_fam', 'photo_transfere'
    ];

    protected $casts = [
        'codbanq' => 'integer',
        'numfam' => 'integer',
        'numembr' => 'integer',
        'numcart' => 'integer',
        'datenais' => 'datetime',
        'sexe' => 'integer',
        'codefiliation' => 'integer',
        'preleve' => 'integer',
        'primbase' => 'integer',
        'primeprelve' => 'integer',
        'dateincorp' => 'datetime',
        'datret' => 'datetime',
        'datecrea' => 'datetime',
        'prebanc' => 'integer',
        'replik' => 'integer',
        'datadh' => 'datetime',
        'carte' => 'integer',
        'certificat' => 'integer',
        'depotcertif' => 'datetime',
        'tutelle' => 'integer',
        'depotutel' => 'datetime',
        'suspendu' => 'integer',
        'dateditioncarte' => 'datetime',
        'montmaj' => 'integer',
        'dateremisecarte' => 'datetime',
        'datesuspend' => 'datetime',
        'plafpharmacie' => 'integer',
        'montmajautre' => 'integer',
        'indivaccid' => 'integer',
        'primeindivaccid' => 'integer',
        'dateincorpindivaccid' => 'datetime',
        'cartedesactive' => 'integer',
        'datecartedesactive' => 'datetime',
        'patho_chronique' => 'integer',
        'accord_patho' => 'integer',
        'date_debut_patho' => 'datetime',
        'date_fin_patho' => 'datetime',
        'taux_majoration' => 'integer',
        'majoration_acpci' => 'integer',
        'status' => 'integer',
        'mode_paiement' => 'integer',
        'retire' => 'integer',
        'plafannuelpharm' => 'integer',
        'enrolement_cnam' => 'integer',
        'confort' => 'integer',
        'plafond_mensuel_fam' => 'integer',
        'plafond_annuel_fam' => 'integer',
        'photo_transfere' => 'integer',
    ];

    public $timestamps = false;


    protected function age(): Attribute
    {
        return Attribute::get(function () {
            if (!$this->datenais) {
                return 0;
            }

            $anneeNaissance = substr($this->datenais, 0, 4);
            return now()->year - intval($anneeNaissance);
        });
    }

    public function scopeCheckMatricule($query, $matricule)
    {
        $adherent = $query->where('matricule', $matricule)->first();

        if ($adherent) {
            return $adherent;
        }

        
        $equival = Equival::where('ancmatricule', $matricule)->first();

        if ($equival) {
            
            return $query->where('matricule', $equival->newmatricule)->first();
        }

        return null;
    }

    public function contratExpire()
    {
        $avenant = Avenant::where('codprod', $this->codprod)
            ->where('actif', 1)
            ->first();

        if (!$avenant) {
            return true; 
        }

        return ($avenant->datech < date('Y-m-d'));
    }

    public function scopeAdherentPrincipal($query, $numfam)
    {
        return $query->select(
                'adherent.matricule',
                'adherent.nomassure',
                'client.numcli as numcli',
                'client.nomcli',
                'adherent.codprod as codprod',
                'adherent.tel',
                'client.codcomp as codcomp',
                'adherent.type_tarif',
                'produit.libprod'
            )
            ->join('produit', 'adherent.codprod', '=', 'produit.codprod')
            ->join('police', 'adherent.polrempl', '=', 'police.polrempl')
            ->join('client', 'police.numcli', '=', 'client.numcli')
            ->where('adherent.numfam', $numfam)
            ->where('adherent.codefiliation', 1);
    }

    public function scopeInfosAssureHabilite($query, string $matricule)
    {
    return $query->select(
            'client.nomcli',
            'produit.codprod',
            'produit.libprod',
            'client.codcomp',
            'adherent.type_tarif',
            'garantieproduit.*'
        )
        ->join('produit', 'adherent.codprod', '=', 'produit.codprod')
        ->join('garantieproduit', 'produit.codprod', '=', 'garantieproduit.codprod')
        ->join('police', 'adherent.polrempl', '=', 'police.polrempl')
        ->join('client', 'police.numcli', '=', 'client.numcli')
        ->where('garantieproduit.codtypgar', 'CONS')
        ->where('adherent.matricule', $matricule);
}




}