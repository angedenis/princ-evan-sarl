<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SogemadAiService;
use PDF;

class GenerateSogemadPdf extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Accepts either --message or --file=path
     *
     * @var string
     */
    protected $signature = 'sogemad:generate-pdf {--message= : Message text} {--file= : Path to file containing message}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Génère le PDF complet pour une question SOGEMAD et retourne le pdf_url';

    public function handle()
    {
        $message = $this->option('message');
        $file = $this->option('file');

        if (!$message && $file) {
            if (!file_exists($file)) {
                $this->error("Fichier non trouvé: $file");
                return 1;
            }
            $message = file_get_contents($file);
        }

        if (!$message) {
            $this->error('Aucun message fourni. Utilisez --message or --file.');
            return 1;
        }

        $this->info('Génération du PDF en cours...');

        try {
            /** @var SogemadAiService $svc */
            $svc = app(SogemadAiService::class);
            $result = $svc->generatePdfForMessage($message, null);

            if (is_array($result) && !empty($result['pdf_url'])) {
                $this->info('PDF généré: ' . $result['pdf_url']);
                echo json_encode(['success' => true, 'pdf_url' => $result['pdf_url']]) . PHP_EOL;
                return 0;
            }

            // Si le service retourne l'URL directement
            if (is_string($result) && strpos($result, 'http') === 0) {
                $this->info('PDF généré: ' . $result);
                echo json_encode(['success' => true, 'pdf_url' => $result]) . PHP_EOL;
                return 0;
            }

            // Fallback: tenter d'extraire les centres depuis le texte brut et générer un PDF localement
            $rows = [];
            $parts = preg_split('/\n\s*\n/', $message);
            foreach ($parts as $p) {
                if (mb_strpos($p, '📍') === false) continue;
                $name = null; $tel = null; $adr = null; $commune = null;
                if (preg_match('/📍\s*(?:\*\*)?(.*?)(?:\*\*)?\s*—/u', $p, $m)) $name = trim($m[1]);
                elseif (preg_match('/📍\s*(.*)/u', $p, $m)) $name = trim($m[1]);
                if (preg_match('/📞\s*([0-9+ \/\\-]+)/u', $p, $m)) $tel = trim($m[1]);
                if (preg_match('/situ[eé]e à\s*(.*?)(?:,\s*Commune|\.|$)/iu', $p, $m)) $adr = trim($m[1]);
                if (preg_match('/Commune[:\s]+([A-Za-zÀ-ÖØ-öø-ÿ\s-]+)/u', $p, $m)) $commune = trim($m[1]);
                $rows[] = ['nompresta' => $name ?: '', 'adresse' => $adr ?: '', 'commune' => $commune ?: '', 'telephone' => $tel ?: ''];
            }

            if (!empty($rows)) {
                $html = '<h2>Centres conventionnés</h2>';
                $html .= '<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;font-family:Arial,Helvetica,sans-serif;font-size:12px;">';
                $html .= '<thead><tr><th>Nom</th><th>Adresse</th><th>Commune</th><th>Téléphone</th></tr></thead><tbody>';
                foreach ($rows as $r) {
                    $html .= '<tr><td>' . htmlspecialchars($r['nompresta']) . '</td><td>' . htmlspecialchars($r['adresse']) . '</td><td>' . htmlspecialchars($r['commune']) . '</td><td>' . htmlspecialchars($r['telephone']) . '</td></tr>';
                }
                $html .= '</tbody></table>';

                $pdf = PDF::loadHTML($html)->setPaper('a4', 'portrait');
                $dir = storage_path('app/public/sogemad_ai');
                if (!file_exists($dir)) @mkdir($dir, 0755, true);
                $filename = 'sogemad_ai_fallback_' . time() . '_' . rand(1000,9999) . '.pdf';
                $fullpath = $dir . DIRECTORY_SEPARATOR . $filename;
                $pdf->save($fullpath);
                $url = url('storage/sogemad_ai/' . $filename);
                $this->info('Fallback PDF généré: ' . $url);
                echo json_encode(['success' => true, 'pdf_url' => $url]) . PHP_EOL;
                return 0;
            }

            $this->error('Échec de la génération du PDF.');
            echo json_encode(['success' => false, 'error' => 'no_pdf']) . PHP_EOL;
            return 1;
        } catch (\Throwable $e) {
            $this->error('Exception: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => $e->getMessage()]) . PHP_EOL;
            return 1;
        }
    }
}
