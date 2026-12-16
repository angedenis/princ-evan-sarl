<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SogemadAiService;

class SogemadAiExportController extends Controller
{
    protected $svc;

    public function __construct(SogemadAiService $svc)
    {
        $this->svc = $svc;
    }

    public function exportPdf(Request $req)
    {
        $data = $req->json()->all();
        $message = $data['message'] ?? null;
        if (!$message) {
            return response()->json(['success' => false, 'error' => 'Paramètre message manquant.'], 400);
        }

        $res = $this->svc->generatePdfForMessage($message);
        if (!empty($res['pdf_url'])) {
            return response()->json(['success' => true, 'pdf_url' => $res['pdf_url']]);
        }
        return response()->json(['success' => false, 'error' => $res['error'] ?? 'Erreur inconnue.'], 500);
    }
}
