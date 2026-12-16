<?php

namespace App\Observers;

use App\Models\Bon;
use App\Services\SogemadAiService;

class BonObserver
{
    protected $ai;

    public function __construct()
    {
        $this->ai = new SogemadAiService();
    }

    /**
     * Handle the Bon "created" event.
     */
    public function created(Bon $bon): void
    {
        // pass minimal data to service
        $data = $bon->toArray();
        $this->ai->handleBonCreated($data);
    }
}
