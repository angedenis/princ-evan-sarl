<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Police extends Model
{
    protected $fillable = array(
                        'numpol',
                        'datadh',
                        'dateff',
                        'datech',
                        'datesaisie',
                        'replik',
                        'suspendu'
                        );
    protected $table = 'police';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    protected $keyType = 'string';
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'polerempl';
    public $timestamps = false;

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class,  'numcli', 'numcli');
    }
}
