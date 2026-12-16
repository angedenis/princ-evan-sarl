<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SogemadAiService;

class SogemadAiController extends Controller
{
    protected $ai;

    public function __construct()
    {
        $this->ai = new SogemadAiService();
    }

    public function assuresOverPlafond(Request $req)
    {
        $percent = $req->input('percent', 80);
        $start = $req->input('start');
        $end = $req->input('end');
        $period = null;
        if ($start && $end) $period = ['start' => $start, 'end' => $end];
        return response()->json($this->ai->queryAssuresOverPlafond($percent, $period));
    }

    public function assuresConsultationsThreshold(Request $req)
    {
        $threshold = (int)$req->input('threshold', 3);
        $days = (int)$req->input('days', 7);
        $start = $req->input('start');
        $end = $req->input('end');
        return response()->json($this->ai->queryAssuresConsultationsThreshold($threshold, $days, $start, $end));
    }

    public function assuresAvgPerBonAboveNetwork(Request $req)
    {
        $start = $req->input('start');
        $end = $req->input('end');
        return response()->json($this->ai->queryAssuresAvgPerBonAboveNetwork($start, $end));
    }

    // Task 2 endpoints
    public function multiPrestatairesHours(Request $req)
    {
        $hours = (int)$req->input('hours', 48);
        $min = (int)$req->input('min', 3);
        $start = $req->input('start');
        $end = $req->input('end');
        return response()->json($this->ai->queryAssuresMultiplePrestatairesInHours($hours, $min, $start, $end));
    }

    public function multiClinicsWeek(Request $req)
    {
        $min = (int)$req->input('min', 2);
        $start = $req->input('start');
        $end = $req->input('end');
        $period = null;
        if ($start && $end) $period = ['start' => $start, 'end' => $end];
        return response()->json($this->ai->queryAssuresMultipleClinicsSameWeek($min, $period));
    }

    public function repeatedMedication(Request $req)
    {
        $days = (int)$req->input('days', 30);
        $min = (int)$req->input('min', 2);
        $start = $req->input('start');
        $end = $req->input('end');
        return response()->json($this->ai->queryAssuresRepeatedMedication($days, $min, $start, $end));
    }
}
