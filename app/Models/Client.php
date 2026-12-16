<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Client extends Model
{
    
    protected $fillable = ['nomcli',
                        'raisocial',
                        'adresse', 
                        'telcli', 
                        'porte',
                        'mtprime',
                        'tauxcom', 
                        'tauxgest' ,
                        'email',
                        'codcomp',
                        'codcom'];


    protected $table = 'client';
    public $timestamps = false;
    protected $primaryKey = 'numcli';

    public function police(): HasOne
    {
        return $this->hasOne(Police::class, 'numcli', 'numcli');
    }

    public function produit(): HasOne
    {
        return $this->hasOne(Produit::class, 'numcli', 'numcli');
    }
}
