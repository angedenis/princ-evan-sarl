<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlafondPharmacie extends Model
{
    protected $table = 'plafond_pharmacies';
    protected $fillable = ['code_pharmacie', 'plafond'];
}
