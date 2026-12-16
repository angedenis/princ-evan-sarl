<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\PharmacieGarde;
use Smalot\PdfParser\Parser as PdfParser;

class PharmacieGardeController extends Controller
{
    private ?array $prestasCache = null;
    private ?array $communesCatalogCache = null;

    public function form()
    {
        return view('pharmacies_garde.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'pdf' => 'nullable|file|mimes:pdf',
            'url' => 'nullable|url',
            'date_garde' => 'nullable|date',
            'mois_garde' => 'nullable|date_format:Y-m',
        ]);

        if (!$request->hasFile('pdf') && !$request->filled('url')) {
            return response()->json(['success' => false, 'message' => 'Fournir un fichier PDF ou une URL.'], 422);
        }

        $sourceUrl = null;
        $pdfPath = null;
        $sourceLabel = null;

        if ($request->hasFile('pdf')) {
            $sourceLabel = (string) $request->file('pdf')->getClientOriginalName();
            $pdfPath = $request->file('pdf')->store('pharmacies_garde');
        } else {
            $sourceUrl = $request->input('url');
            $sourceLabel = (string) parse_url((string) $sourceUrl, PHP_URL_PATH);
            $contents = @file_get_contents($sourceUrl);
            if ($contents === false) {
                return response()->json(['success' => false, 'message' => 'Impossible de télécharger le PDF.'], 400);
            }
            $filename = 'pharmacies_garde/'.md5($sourceUrl).'.pdf';
            Storage::put($filename, $contents);
            $pdfPath = $filename;
        }

        $absolute = storage_path('app/'.$pdfPath);
        $parser = new PdfParser();
        $pdf = $parser->parseFile($absolute);
        $text = $pdf->getText();
        $isGardeInterieur = $this->isGardeInterieurSource($sourceLabel);

        $fallbackYear = null;
        if ($request->filled('mois_garde')) {
            $fallbackYear = (int) substr((string) $request->input('mois_garde'), 0, 4);
        } elseif ($request->filled('date_garde')) {
            $fallbackYear = (int) date('Y', strtotime((string) $request->input('date_garde')));
        }

        // Analyse par page pour associer un titre de semaine par page
        $entries = [];
        $defaultPeriodeDebut = null;
        $defaultPeriodeFin = null;
        try {
            $pages = method_exists($pdf, 'getPages') ? $pdf->getPages() : [];
        } catch (\Throwable $e) {
            $pages = [];
        }
        if (!empty($pages)) {
            $carryInteriorCommune = null;
            foreach ($pages as $pageIndex => $page) {
                $ptxt = method_exists($page, 'getText') ? $page->getText() : '';
                [$deb, $fin] = $this->detectWeeklyRange($ptxt, $fallbackYear);
                if (!$defaultPeriodeDebut && $deb) { $defaultPeriodeDebut = $deb; }
                if (!$defaultPeriodeFin && $fin) { $defaultPeriodeFin = $fin; }
                $pageEntries = $this->extractEntriesFromText($ptxt, $isGardeInterieur);

                if ($isGardeInterieur && !empty($carryInteriorCommune)) {
                    foreach ($pageEntries as &$pe) {
                        if (!empty($pe['commune'])) {
                            break;
                        }
                        $pe['commune'] = $carryInteriorCommune;
                    }
                    unset($pe);
                }

                foreach ($pageEntries as $pe) {
                    $pe['__page_index'] = $pageIndex + 1;
                    if ($deb || $fin) {
                        $pe['semaine_debut'] = $deb;
                        $pe['semaine_fin'] = $fin;
                        $pe['semaine_titre'] = $this->makeWeeklyTitle($deb, $fin);
                    }
                    $entries[] = $pe;
                }

                if ($isGardeInterieur) {
                    foreach ($pageEntries as $pe) {
                        if (!empty($pe['commune'])) {
                            $carryInteriorCommune = $pe['commune'];
                        }
                    }
                }
            }
        } else {
            // fallback: tout le document
            $entries = $this->extractEntriesFromText($text, $isGardeInterieur);
            [$defaultPeriodeDebut, $defaultPeriodeFin] = $this->detectWeeklyRange($text, $fallbackYear);
            foreach ($entries as &$e) {
                if ($defaultPeriodeDebut || $defaultPeriodeFin) {
                    $e['semaine_debut'] = $defaultPeriodeDebut;
                    $e['semaine_fin'] = $defaultPeriodeFin;
                    $e['semaine_titre'] = $this->makeWeeklyTitle($defaultPeriodeDebut, $defaultPeriodeFin);
                }
            }
            unset($e);
        }

        $dateGarde = $request->date_garde ? date('Y-m-d', strtotime($request->date_garde)) : null;
        $moisGarde = $request->mois_garde ?: ($dateGarde ? substr($dateGarde, 0, 7) : null);

        // Déterminer période par défaut à partir de la détection page (si fournie)
        $periodeDebut = $defaultPeriodeDebut;
        $periodeFin = $defaultPeriodeFin;

        // If no explicit date/mois provided, fall back to detected weekly range (start date)
        if (!$dateGarde && $periodeDebut) {
            $dateGarde = $periodeDebut;
        }
        if (!$moisGarde && $dateGarde) {
            $moisGarde = substr($dateGarde, 0, 7);
        }

        $batchSize = 100;
        $buffer = [];
        $now = now();
        $total = count($entries);
        $insertedBatches = 0;
        $rowsWithWeek = 0;

        foreach ($entries as $entry) {
            // Attach page-level weekly range if present on entry; fallback to document-level
            $rawWithPeriode = $entry;
            if (!isset($rawWithPeriode['semaine_debut']) && ($periodeDebut || $periodeFin)) {
                $rawWithPeriode['semaine_debut'] = $periodeDebut;
                $rawWithPeriode['semaine_fin'] = $periodeFin;
                $rawWithPeriode['semaine_titre'] = $this->makeWeeklyTitle($periodeDebut, $periodeFin);
            }

            // Liste dynamique des communes (table commune) + fallback
            $knownCommunes = $this->getKnownCommunes();

            $entryCommune = $entry['commune'] ?? null;
            $entryAdresse = $entry['adresse'] ?? null;

            // Normalisation ASCII + majuscules pour comparaison
            $norm = function($s) {
                if ($s === null) return null;
                $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
                $s = preg_replace('/[^A-Z0-9\s]/i', ' ', $s);
                $s = preg_replace('/\s+/', ' ', $s);
                return trim(strtoupper($s));
            };

            $entryCommuneNorm = $norm($entryCommune);
            $entryAdresseNorm = $norm($entryAdresse);

            $commune = null;

            // Priorité absolue à la commune extraite depuis le PDF (ex: garde intérieur)
            if (!empty($entryCommuneNorm)) {
                $commune = $this->detectCommuneFromCandidate((string) $entryCommune) ?: strtoupper(trim((string) $entryCommune));
            }

            foreach ($knownCommunes as $kc) {
                $kcNorm = $norm($kc);
                if ($entryCommuneNorm && strpos($entryCommuneNorm, $kcNorm) === 0) {
                    $commune = $kc;
                    break;
                }
                if ($entryAdresseNorm && strpos($entryAdresseNorm, $kcNorm) === 0) {
                    $commune = $kc;
                    break;
                }
            }

            // Analyse quartier: prendre la partie avant le premier '/' si présente
            $quartier = null;
            if (!empty($entryAdresse)) {
                $partsSlash = preg_split('/\s*\/\s*/', $entryAdresse);
                $firstPartRaw = trim($partsSlash[0] ?? '');

                // Normaliser les préfixes TEL/TÉL etc. pour faciliter la détection des numéros
                $firstPartRaw = preg_replace('/\bT[ÉE]?L\.?\b[:\s\-]*/iu', '', $firstPartRaw);
                $firstPartRaw = preg_replace('/^[:\s\-]+/', '', $firstPartRaw);
                // remove leading punctuation leftover (dots, slashes, etc.)
                $firstPartRaw = preg_replace('/^[^\p{L}\p{N}]+/u', '', $firstPartRaw);

                // Si la première partie commence par des groupes de chiffres (ex: numéros de téléphone), les enlever
                // On considère une suite de groupes de 2 chiffres séparés par espaces/./-// comme un numéro
                if (preg_match('/^\s*(?:\d{2}(?:[\s\.\-\/]|$)){3,}/', $firstPartRaw)) {
                    $firstPartRaw = preg_replace('/^\s*(?:\d{2}(?:[\s\.\-\/]|$))+/', '', $firstPartRaw);
                    $firstPartRaw = trim($firstPartRaw, " \t\/.-_");
                }

                // Si après suppression des nombres la première partie est vide, utiliser la partie après '/' si disponible
                if ($firstPartRaw === '') {
                    $after = trim(implode(' / ', array_slice($partsSlash, 1)));
                    // retirer numéros initiaux éventuels également
                    if (preg_match('/^\s*(?:\d{2}(?:[\s\.\-\/]|$)){3,}/', $after)) {
                        $after = preg_replace('/^\s*(?:\d{2}(?:[\s\.\-\/]|$))+/', '', $after);
                        $after = trim($after, " \t\/.-_");
                    }
                    $firstPartRaw = $after;
                }

                $quartier = strtoupper($firstPartRaw);

                // Si l'adresse commence par un numéro romain + mot (ex: "II PLATEAUX"), utiliser cela comme commune
                $tokens = preg_split('/[\s,\/]+/', $entryAdresseNorm);
                if (isset($tokens[0]) && preg_match('/^(I|II|III|IV|V|VI|VII|VIII|IX|X)$/', $tokens[0]) && isset($tokens[1])) {
                    $commune = strtoupper($tokens[0].' '. $tokens[1]);
                }
            }

            // Si aucune commune détectée précédemment, vérifier début d'adresse contre knownCommunes
            if (empty($commune)) {
                foreach ($knownCommunes as $kc) {
                    $kcNorm = $norm($kc);
                    if ($entryAdresseNorm && strpos($entryAdresseNorm, $kcNorm) === 0) {
                        $commune = $kc;
                        break;
                    }
                }
            }

            // Fallback: n'accepter le 'commune' que si elle correspond à la liste connue
            if (empty($commune)) {
                $fromName = $entry['commune'] ?? null;
                if (!empty($fromName)) {
                    $fromNorm = $norm($fromName);
                    foreach ($knownCommunes as $kc) {
                        if (strpos($fromNorm, $norm($kc)) === 0) {
                            $commune = $kc;
                            break;
                        }
                    }
                }
                // sinon, NE PAS assigner un token arbitraire de l'adresse comme commune
            }

            // pharmacie: forcer le préfixe "PHARMACIE" si absent
            $rawNom = $entry['nom'] ?? null;
            if ($rawNom) {
                if (!preg_match('/^(PHARMACIE|PHCIE)\b/i', $rawNom)) {
                    $pharmacie = 'PHARMACIE '.trim($rawNom);
                } else {
                    $pharmacie = preg_replace('/^PHCIE\b/i', 'PHARMACIE', $rawNom);
                }
                $pharmacie = strtoupper($pharmacie);
            } else {
                $pharmacie = null;
            }

            // medecin: prefer entry['medecin'] extracted earlier, else extract from contact (MME/M.)
            $medecin = $entry['medecin'] ?? null;
            if (empty($medecin) && !empty($entry['contact'])) {
                $contactSrc = $entry['contact'];
                if (preg_match('/\b(MME|M\.?|DR|DR\.?|DOCTEUR)\s+([A-Z][A-Z\s\-]+)/i', $contactSrc, $mc)) {
                    $medecin = trim(($mc[1] ?? '').' '.trim($mc[2] ?? ''));
                }
            }
            if ($medecin) {
                $medecin = strtoupper($medecin);
            }

            // numero: prendre le premier numéro de la liste de téléphones ou extraire depuis contact
            $numero = null;
            if (!empty($entry['telephones']) && is_array($entry['telephones']) && count($entry['telephones'])>0) {
                $numero = trim($entry['telephones'][0]);
            } elseif (!empty($entry['contact'])) {
                if (preg_match('/(\d{2} ?\d{2} ?\d{2} ?\d{2} ?\d{2})/', $entry['contact'], $pm)) {
                    $numero = preg_replace('/\s+/', ' ', trim($pm[1]));
                }
            }

            // semaine debut / fin en format ISO (YYYY-MM-DD)
            $semaine_debut = $rawWithPeriode['semaine_debut'] ?? null;
            $semaine_fin = $rawWithPeriode['semaine_fin'] ?? null;
            if ($semaine_debut || $semaine_fin) {
                $rowsWithWeek++;
            }

            $row = [
                'commune' => $commune,
                'quartier' => $quartier,
                'pharmacie' => $pharmacie,
                'medecin' => $medecin,
                'numero' => $numero,
                'mois_garde' => $moisGarde,
                'date_garde' => $dateGarde,
                'semaine_debut' => $semaine_debut,
                'semaine_fin' => $semaine_fin,
                'raw_entry' => json_encode($rawWithPeriode),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $buffer[] = $row;
            if (count($buffer) >= $batchSize) {
                DB::table('pharmacie_gardes')->insert($buffer);
                $buffer = [];
                $insertedBatches++;
            }
        }

        if (!empty($buffer)) {
            DB::table('pharmacie_gardes')->insert($buffer);
            $insertedBatches++;
        }

        return response()->json([
            'success' => true,
            'total' => $total,
            'batches' => $insertedBatches,
            'batch_size' => $batchSize,
            'semaine_detectee' => [
                'debut' => $defaultPeriodeDebut,
                'fin' => $defaultPeriodeFin,
            ],
            'lignes_avec_semaine' => $rowsWithWeek,
        ]);
    }

    // Detect patterns like "SAMEDI 06 AU VENDREDI 12 SEPTEMBRE 2025",
    // "DU 29 MARS AU 04 AVRIL 2026" and variants without explicit year.
    private function detectWeeklyRange(string $text, ?int $defaultYear = null): array
    {
        $mois = [
            'JANVIER' => '01','FÉVRIER' => '02','FEVRIER' => '02','MARS' => '03','AVRIL' => '04','MAI' => '05','JUIN' => '06',
            'JUILLET' => '07','AOÛT' => '08','AOUT' => '08','SEPTEMBRE' => '09','OCTOBRE' => '10','NOVEMBRE' => '11','DÉCEMBRE' => '12','DECEMBRE' => '12'
        ];
        $upper = strtoupper(str_replace(['’', 'À'], ["'", 'A'], $text));
        $year = $defaultYear ?: (int) date('Y');

        $buildRange = function (string $d1, string $m1, string $y1, string $d2, string $m2, string $y2): array {
            if (!checkdate((int) $m1, (int) $d1, (int) $y1) || !checkdate((int) $m2, (int) $d2, (int) $y2)) {
                return [null, null];
            }
            return [
                sprintf('%04d-%02d-%02d', (int) $y1, (int) $m1, (int) $d1),
                sprintf('%04d-%02d-%02d', (int) $y2, (int) $m2, (int) $d2),
            ];
        };

        // SAMEDI 06 AU VENDREDI 12 SEPTEMBRE 2025
        if (preg_match('/\b(?:LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|SAMEDI|DIMANCHE)\s+(\d{1,2})\s+(?:AU|A)\s+(?:LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|SAMEDI|DIMANCHE)\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\s+(\d{4})/u', $upper, $m)) {
            $mn = $mois[$m[3]] ?? null;
            if ($mn) {
                return $buildRange($m[1], $mn, $m[4], $m[2], $mn, $m[4]);
            }
        }

        // SAMEDI 28 MARS AU VENDREDI 03 AVRIL 2026
        if (preg_match('/\b(?:LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|SAMEDI|DIMANCHE)\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\s+(?:AU|A)\s+(?:LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|SAMEDI|DIMANCHE)\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\s+(\d{4})/u', $upper, $m)) {
            $m1 = $mois[$m[2]] ?? null;
            $m2 = $mois[$m[4]] ?? null;
            if ($m1 && $m2) {
                return $buildRange($m[1], $m1, $m[5], $m[3], $m2, $m[5]);
            }
        }

        // DU 06 AU 12 SEPTEMBRE 2025
        if (preg_match('/\bDU\s+(\d{1,2})\s+(?:AU|A)\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\s+(\d{4})/u', $upper, $m)) {
            $mn = $mois[$m[3]] ?? null;
            if ($mn) {
                return $buildRange($m[1], $mn, $m[4], $m[2], $mn, $m[4]);
            }
        }

        // DU 29 MARS AU 04 AVRIL 2026
        if (preg_match('/\bDU\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\s+(?:AU|A)\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\s+(\d{4})/u', $upper, $m)) {
            $m1 = $mois[$m[2]] ?? null;
            $m2 = $mois[$m[4]] ?? null;
            if ($m1 && $m2) {
                return $buildRange($m[1], $m1, $m[5], $m[3], $m2, $m[5]);
            }
        }

        // DU 29 MARS AU 04 AVRIL (sans année explicite)
        if (preg_match('/\bDU\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\s+(?:AU|A)\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\b/u', $upper, $m)) {
            $m1 = $mois[$m[2]] ?? null;
            $m2 = $mois[$m[4]] ?? null;
            if ($m1 && $m2) {
                $y1 = $year;
                $y2 = $year;
                if ((int) $m2 < (int) $m1) {
                    $y2 = $year + 1;
                }
                return $buildRange($m[1], $m1, (string) $y1, $m[3], $m2, (string) $y2);
            }
        }

        // DU 06 AU 12 SEPTEMBRE (sans année explicite)
        if (preg_match('/\bDU\s+(\d{1,2})\s+(?:AU|A)\s+(\d{1,2})\s+([A-ZÉÈÊÎÔÛÂÙÇ]+)\b/u', $upper, $m)) {
            $mn = $mois[$m[3]] ?? null;
            if ($mn) {
                return $buildRange($m[1], $mn, (string) $year, $m[2], $mn, (string) $year);
            }
        }

        return [null, null];
    }

    private function makeWeeklyTitle(?string $debut, ?string $fin): ?string
    {
        if (!$debut && !$fin) return null;
        $jours = ['DIMANCHE','LUNDI','MARDI','MERCREDI','JEUDI','VENDREDI','SAMEDI'];
        $mois = ['JANVIER','FÉVRIER','MARS','AVRIL','MAI','JUIN','JUILLET','AOÛT','SEPTEMBRE','OCTOBRE','NOVEMBRE','DÉCEMBRE'];
        $d1 = $debut ? date_create($debut) : ($fin ? date_create($fin) : null);
        $d2 = $fin ? date_create($fin) : $d1;
        if (!$d1 || !$d2) return null;
        $fmt = function($d) use ($jours, $mois) {
            $j = $jours[(int)$d->format('w')];
            $num = $d->format('d');
            $m = $mois[(int)$d->format('n') - 1];
            $y = $d->format('Y');
            return "$j $num $m $y";
        };
        return 'SEMAINE DU '.$fmt($d1).' AU '.$fmt($d2);
    }

    public function index(Request $request)
    {
        $query = PharmacieGarde::query();
        if ($request->filled('date')) {
            $query->where('date_garde', $request->input('date'));
        }
        if ($request->filled('mois')) {
            $query->where('mois_garde', $request->input('mois'));
        }
        // Filtre par commune (nouveau champ `commune`)
        if ($request->filled('commune')) {
            $commune = $request->input('commune');
            $query->where('commune', $commune);
        }
        // Filtre par quartier (rechercher partiel)
        if ($request->filled('quartier')) {
            $quartier = $request->input('quartier');
            $query->where(function($q) use ($quartier) {
                $q->where('quartier', 'like', '%'.trim($quartier).'%')
                  ->orWhere('raw_entry->quartier', 'like', '%'.trim($quartier).'%');
            });
        }

        if ($request->wantsJson()) {
            $rows = $query
                ->orderByRaw("CASE WHEN commune IS NULL OR commune = '' THEN 1 ELSE 0 END")
                ->orderBy('commune')
                ->orderBy('pharmacie')
                ->limit(1000)
                ->get();
            // Ajouter le statut de conventionnement à chaque ligne
            foreach ($rows as $row) {
                $row->est_conventionnee = $this->isPharmacieConventionne($row->pharmacie);
            }
            return response()->json(['success' => true, 'data' => $rows]);
        }

        $dates = PharmacieGarde::select('date_garde')
            ->whereNotNull('date_garde')
            ->distinct()
            ->orderByDesc('date_garde')
            ->limit(30)
            ->pluck('date_garde');

        $mois = PharmacieGarde::select('mois_garde')
            ->whereNotNull('mois_garde')
            ->distinct()
            ->orderByDesc('mois_garde')
            ->limit(30)
            ->pluck('mois_garde');

        $rows = $query
            ->orderByRaw("CASE WHEN commune IS NULL OR commune = '' THEN 1 ELSE 0 END")
            ->orderBy('commune')
            ->orderBy('pharmacie')
            ->limit(1000)
            ->get();

        // Vérifier le conventionnement pour chaque pharmacie
        foreach ($rows as $row) {
            $row->est_conventionnee = $this->isPharmacieConventionne($row->pharmacie);
        }

        // Liste des communes pour les filtres
        $communes = DB::table('commune')->select('idcommune','nomcommune')->orderBy('nomcommune')->get();
        // Liste des quartiers pour la datalist (distinct)
        $quartiers = PharmacieGarde::select('quartier')
            ->whereNotNull('quartier')
            ->distinct()
            ->orderBy('quartier')
            ->pluck('quartier');
        // Liste des semaines (distinctes) pour le filtre
        $weekRows = DB::table('pharmacie_gardes')
            ->select('semaine_debut','semaine_fin')
            ->whereNotNull('semaine_debut')
            ->distinct()
            ->orderByDesc('semaine_debut')
            ->get();
        $weeks = [];
        foreach ($weekRows as $w) {
            $sd = $w->semaine_debut;
            $sf = $w->semaine_fin;
            $label = trim(($sd ? date('d/m/Y', strtotime($sd)) : '') . ' — ' . ($sf ? date('d/m/Y', strtotime($sf)) : ''));
            $value = ($sd ?: '') . '|' . ($sf ?: '');
            $weeks[$value] = $label;
        }

        return view('pharmacies_garde.liste', [
            'rows' => $rows,
            'dates' => $dates,
            'selectedDate' => $request->input('date'),
            'mois' => $mois,
            'selectedMois' => $request->input('mois'),
            'communes' => $communes,
            'selectedCommune' => $request->input('commune'),
            'quartiers' => $quartiers,
            'selectedQuartier' => $request->input('quartier'),
            // semaines
            'weeks' => $weeks,
            'selectedSemaine' => $request->input('semaine'),
            // conventionnée selection
            'selectedConventionnee' => $request->input('conventionnee'),
        ]);
    }

    /**
     * Vérifier si une pharmacie est conventionnée
     * @param string|null $nomPharmacy
     * @return bool
     */
    /**
     * Normalise un nom de pharmacie en tableau de mots significatifs
     * (supprime accents, parenthèses, ponctuation, mots vides).
     */
    private function normalizePharmacyWords(string $s): array
    {
        $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
        $s = strtoupper($s);
        $s = preg_replace('/\bPHCIE\b/', 'PHARMACIE', $s);
        $s = preg_replace('/[^A-Z0-9\s]/', ' ', $s);
        $s = preg_replace('/\s+/', ' ', trim($s));
        // Étendre les abréviations courantes
        $s = preg_replace('/\bST\b/', 'SAINT', $s);
        $s = preg_replace('/\bSTE\b/', 'SAINTE', $s);
        $stopwords = ['DE', 'DU', 'LA', 'LE', 'LES', 'DES', 'D', 'L', 'ET', 'EN', 'A', 'AU', 'AUX', 'SA', 'SAS', 'SARL', 'EURL'];
        return array_values(array_unique(array_filter(
            explode(' ', $s),
            fn($w) => strlen($w) >= 2 && !in_array($w, $stopwords)
        )));
    }

    /**
     * Retourne tous les noms de prestataires (mise en cache pour éviter N requêtes).
     */
    private function getPrestasNoms(): array
    {
        if ($this->prestasCache === null) {
            $this->prestasCache = DB::table('presta')
                ->whereNotNull('nompresta')
                ->pluck('nompresta')
                ->toArray();
        }
        return $this->prestasCache;
    }

    private function normalizeText(?string $s): string
    {
        if ($s === null) {
            return '';
        }

        $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
        $s = strtoupper($s);
        $s = preg_replace('/[^A-Z0-9\s\-\']/', ' ', $s);

        return trim(preg_replace('/\s+/', ' ', $s));
    }

    private function getKnownCommunes(): array
    {
        if ($this->communesCatalogCache !== null) {
            return $this->communesCatalogCache;
        }

        $communes = [];
        try {
            $rows = DB::table('commune')
                ->whereNotNull('nomcommune')
                ->pluck('nomcommune')
                ->toArray();

            foreach ($rows as $name) {
                $clean = $this->normalizeText((string) $name);
                if ($clean !== '') {
                    $communes[$clean] = $clean;
                }
            }
        } catch (\Throwable $e) {
            // fallback handled below
        }

        if (empty($communes)) {
            foreach ([
                'ABOBO','ANYAMA','ADJAME','ALEPE','ATTECOUBE','ABATTA','AKOUEDO','BINGERVILLE',
                'BROFODOUME','COCODY','KOUMASSI','MARCORY','MONTEZO','PLATEAU','PORT BOUET',
                'TREICHVILLE','YOPOUGON','ABENGOUROU','ABOISSO'
            ] as $name) {
                $communes[$name] = $name;
            }
        }

        $this->communesCatalogCache = array_values($communes);
        return $this->communesCatalogCache;
    }

    private function detectCommuneFromCandidate(?string $candidate): ?string
    {
        $candidateNorm = $this->normalizeText($candidate);
        if ($candidateNorm === '') {
            return null;
        }

        foreach ($this->getKnownCommunes() as $kc) {
            $kcNorm = $this->normalizeText($kc);
            if ($kcNorm === '') {
                continue;
            }

            if ($candidateNorm === $kcNorm || str_starts_with($candidateNorm, $kcNorm) || str_contains($candidateNorm, ' '.$kcNorm.' ')) {
                return $kc;
            }
        }

        return null;
    }

    /**
     * Vérifier si une pharmacie est conventionnée.
     * Étape 1 : correspondance exacte ou préfixe (SARL, etc.).
     * Étape 2 : correspondance par ensemble de mots indépendamment de l'ordre
     *           ex: "PHARMACIE MIRIA (NOUVELLE)" == "NOUVELLE PHARMACIE MIRIA".
     */
    private function isPharmacieConventionne(?string $nomPharmacy): bool
    {
        if (!$nomPharmacy) {
            return false;
        }

        $normalized = strtoupper(trim($nomPharmacy));

        // 1. Correspondance exacte ou préfixe (ex: PHARMACIE SERVIR ≈ PHARMACIE SERVIR SARL)
        $exists = DB::table('presta')
            ->where(function ($q) use ($normalized) {
                $q->whereRaw('UPPER(TRIM(nompresta)) = ?', [$normalized])
                  ->orWhereRaw('UPPER(TRIM(nompresta)) LIKE ?', [$normalized . ' %'])
                  ->orWhereRaw('? LIKE CONCAT(UPPER(TRIM(nompresta)), \' %\')', [$normalized]);
            })
            ->exists();

        if ($exists) {
            return true;
        }

        // 2. Correspondance par ensemble de mots (ordre inversé, parenthèses, variantes)
        $inputWords = $this->normalizePharmacyWords($nomPharmacy);
        if (count($inputWords) < 2) {
            return false;
        }

        foreach ($this->getPrestasNoms() as $nompresta) {
            $prestaWords = $this->normalizePharmacyWords($nompresta);
            if (count($prestaWords) < 2) {
                continue;
            }
            $smaller = count($inputWords) <= count($prestaWords) ? $inputWords : $prestaWords;
            $larger  = count($inputWords) <= count($prestaWords) ? $prestaWords : $inputWords;
            // Tous les mots du nom le plus court doivent être présents dans l'autre
            if (count(array_intersect($smaller, $larger)) === count($smaller)) {
                return true;
            }
        }

        return false;
    }

    private function extractEntriesFromText(string $text, bool $useInteriorMapping = false): array
    {
        $lines = preg_split('/\r?\n/', $text);
        $entries = [];

        $current = null;
        $currentSection = null; // track SECTION / commune heading
        $communeQueue = [];

        // communes connues (catalogue dynamique + fallback)
        $knownCommunes = $this->getKnownCommunes();
        $flush = function () use (&$entries, &$current, &$currentSection) {
            if ($current !== null) {
                // appliquer la section courante comme commune si la commune n'est pas fournie
                if (empty($current['commune']) && !empty($currentSection)) {
                    $current['commune'] = $currentSection;
                }
                // Si l'adresse est vide mais le contact contient une description, extraire la partie non-numérique
                if (empty(trim($current['adresse'] ?? '')) && !empty($current['contact'])) {
                    $ct = $current['contact'];
                    // retirer labels TEL/TÉL and separators
                    $ct = preg_replace('/\bT[ÉE]?L\.?\b/iu', ' ', $ct);
                    // split parts by slash and prefer the last descriptive part
                    $parts = preg_split('/\s*\/\s*/', $ct);
                    $cand = trim(end($parts));
                    // remove leading phone-like groups
                    if (preg_match('/^\s*(?:\d{2}(?:[\s\.\-\/]|$)){2,}/', $cand)) {
                        $cand = preg_replace('/^\s*(?:\d{2}(?:[\s\.\-\/]|$))+/', '', $cand);
                        $cand = trim($cand, " \t\/.\-_");
                    }
                    // if candidate still contains numbers at start, try subsequent parts
                    if ($cand === '' && count($parts) > 1) {
                        foreach (array_slice($parts, 0, -1) as $p) {
                            $p2 = trim($p);
                            $p2 = preg_replace('/\bT[ÉE]?L\.?\b/iu', ' ', $p2);
                            if (!preg_match('/^(?:\d{2}(?:[\s\.\-\/]|$)){2,}/', $p2) && trim($p2) !== '') {
                                $cand = $p2; break;
                            }
                        }
                    }
                    $current['adresse'] = $cand;
                }
                $current['adresse'] = trim($current['adresse'] ?? '');
                $entries[] = $current;
                $current = null;
            }
        };

        foreach ($lines as $rawLine) {
            $line = trim(preg_replace('/\s+/', ' ', $rawLine));
            if ($line === '') {
                continue;
            }

            if ($useInteriorMapping) {
                $sousSectionCommune = $this->detectCommuneFromSousSectionLine($line);
                if (!empty($sousSectionCommune)) {
                    $currentSection = $sousSectionCommune;
                    $communeQueue[] = $sousSectionCommune;
                    continue;
                }
            }

            $lineStartCommune = $this->detectCommuneFromLineStart($line);

            // Format "garde intérieur": colonne gauche avec communes alignées à chaque pharmacie.
            if ($useInteriorMapping && $current === null && $this->isLikelyInteriorCommuneLine($line)) {
                $detected = $lineStartCommune ?: $this->detectCommuneFromCandidate($line);
                if ($detected) {
                    $communeQueue[] = $detected;
                    continue;
                }
                $communeQueue[] = $this->normalizeCommuneLabel($line);
                continue;
            }

            // Lignes de section en garde intérieur: "SONGON-AGBAN / ...", "KM 17 / SONGON ..."
            // On conserve la commune de section pour les pharmacies suivantes.
            if ($useInteriorMapping && $current === null && $lineStartCommune && !preg_match('/\b(PHARMACIE|PHCIE)\b/i', $line)) {
                $currentSection = $lineStartCommune;
                $communeQueue[] = $lineStartCommune;
                continue;
            }

            // Detect section headings like "SECTION DE YOPOUGON" or bare commune lines
            if (preg_match('/^\s*SECTION\b/i', $line) || preg_match('/^\s*SECTION\s+(?:DE|DU|D\'|D’)?\s*/i', $line)) {
                // extract possible commune after SECTION
                if (preg_match('/^\s*SECTION(?:\s+DE|\s+DU|\s+D\'|\s+D’)?\s+(.+)$/i', $line, $ms)) {
                    $candidate = strtoupper(trim(preg_replace('/[^A-Z0-9\s\-]/i', ' ', $ms[1])));
                    // normalize and try to match known communes
                    foreach ($knownCommunes as $kc) {
                        if (strpos($candidate, strtoupper($kc)) !== false) {
                            $currentSection = $kc;
                            break;
                        }
                    }
                    // fallback: only accept if first token looks like a known commune or roman numeral + token
                    if (!$currentSection) {
                        $t = preg_split('/\s+/', $candidate);
                        $first = $t[0] ?? null;
                        if ($first) {
                            $firstNorm = trim(preg_replace('/[^A-Z0-9]/', '', $first));
                            if (in_array($firstNorm, array_map('strtoupper', $knownCommunes))) {
                                $currentSection = $firstNorm;
                            } elseif (preg_match('/^(I|II|III|IV|V|VI|VII|VIII|IX|X)$/', $firstNorm)) {
                                // if roman numeral, try to keep it with next token
                                $next = $t[1] ?? null;
                                if ($next) {
                                    $currentSection = strtoupper($firstNorm.' '.trim($next));
                                }
                            } else {
                                // do not set ambiguous headings like 'EME' or 'TRANCHE'
                                $currentSection = null;
                            }
                        }
                    }
                }
                continue;
            }

            // Bare line equal to a commune name (uppercase) => set current section
            // Do not override an existing SECTION header (e.g., 'SECTION DE COCODY') with inner subtitles
            $upperLine = trim(preg_replace('/[^A-Z0-9\s]/i', ' ', strtoupper($line)));
            if (empty($currentSection)) {
                foreach ($knownCommunes as $kc) {
                    if ($upperLine === strtoupper($kc)) {
                        $currentSection = $kc;
                        continue 2;
                    }
                }
            }

            // Header line example: "PHCIE DE LA MAIRIE ABOBO / M. EBY ... / TEL. 27 24 39 32 48/"
            // accept headers that contain PHARMACIE/PHCIE even if not at line start (e.g., "Secteur 1 PHCIE ...")
            if (preg_match('/\b(PHARMACIE|PHCIE)\b/i', $line) || preg_match('/^\s*Secteur\s*\d+/i', $line)) {
                // If line starts with 'Secteur N', strip that prefix to process the header normally
                $line = preg_replace('/^\s*Secteur\s*\d+\s*/i', '', $line);
                // Commit previous item
                $flush();
                // Commit previous item
                $flush();

                // Extract name up to first slash, and capture remaining as contact info
                $parts = preg_split('/\s*\/\s*/', $line);
                $firstPart = $parts[0] ?? $line;

                // Cas fréquent en garde intérieur: "VILLE PHCIE NOM ..."
                $prefCommune = null;
                $prefCommuneRaw = null;
                if (preg_match('/^(.+?)\s+(?:PHARMACIE|PHCIE)\b/i', $firstPart, $mc)) {
                    $prefCommuneRaw = trim((string) ($mc[1] ?? ''));
                    $prefCommune = $this->detectCommuneFromCandidate($prefCommuneRaw);
                }
                if (empty($prefCommune) && $useInteriorMapping && !empty($prefCommuneRaw)) {
                    $candidate = preg_replace('/\s*\/.*$/', '', $prefCommuneRaw);
                    $candidate = preg_replace('/\bKM\s*\d+.*$/i', '', $candidate);
                    if ($this->isLikelyCommuneLabel($candidate)) {
                        $prefCommune = $this->normalizeCommuneLabel($candidate);
                    } elseif (!empty($currentSection)) {
                        $prefCommune = $currentSection;
                    }
                }

                // Remove leading keyword variants
                $name = preg_replace('/^(?:.+?\s+)?(?:PHARMACIE|PHCIE)\s*/i', '', $firstPart);

                // Remaining parts may contain contact/medecin info
                $contact = null;
                if (count($parts) > 1) {
                    $contact = trim(implode(' / ', array_slice($parts, 1)));
                }

                // Try to extract phone numbers from the whole header line (TEL, TÉL, TEL.)
                $phones = [];
                if (preg_match_all('/T[ÉE]L\.?\s*([0-9\s]{6,})/i', $line, $m)) {
                    foreach ($m[1] as $grp) {
                        $phones[] = preg_replace('/\s+/', ' ', trim($grp));
                    }
                }

                $current = [
                    'nom' => trim($name),
                    'telephones' => $phones,
                    'adresse' => '',
                    'contact' => $contact,
                ];

                if (!empty($prefCommune)) {
                    $current['commune'] = $prefCommune;
                }

                if ($useInteriorMapping && empty($current['commune']) && !empty($communeQueue)) {
                    $current['commune'] = array_shift($communeQueue);
                }
                // If there are remaining parts after the first slash, they may be manager/contact; ignore for matching
                continue;
            }
            // Fallback: some headers don't contain the word 'PHARMACIE' but include uppercase name tokens and a TEL marker
            // e.g. "PHCIE BOULEVARD Y4/ MME ... - TEL. 05 75 37 44 15 / 01 71 23 65 56"
            elseif (preg_match('/\bTEL|T[ÉE]L\b/i', $line)) {
                // count uppercase tokens as heuristic for a header line
                if (preg_match_all('/\b[A-Z]{2,}\b/', $line, $mu) && count($mu[0]) >= 3) {
                    // Treat as header: extract name portion before first slash or before TEL
                    $parts = preg_split('/\s*\/\s*/', $line);
                    $firstPart = $parts[0] ?? $line;
                    $prefCommune = null;
                    $prefCommuneRaw = null;
                    if (preg_match('/^(.+?)\s+(?:PHARMACIE|PHCIE)\b/i', $firstPart, $mc)) {
                        $prefCommuneRaw = trim((string) ($mc[1] ?? ''));
                        $prefCommune = $this->detectCommuneFromCandidate($prefCommuneRaw);
                    }
                    if (empty($prefCommune) && $useInteriorMapping && !empty($prefCommuneRaw)) {
                        $candidate = preg_replace('/\s*\/.*$/', '', $prefCommuneRaw);
                        $candidate = preg_replace('/\bKM\s*\d+.*$/i', '', $candidate);
                        if ($this->isLikelyCommuneLabel($candidate)) {
                            $prefCommune = $this->normalizeCommuneLabel($candidate);
                        } elseif (!empty($currentSection)) {
                            $prefCommune = $currentSection;
                        }
                    }
                    // remove trailing phone segment if present
                    $firstPart = preg_replace('/[\-–—]\s*T[ÉE]?L\.?/iu', ' ', $firstPart);
                    $firstPart = preg_replace('/\bT[ÉE]?L\.?\b.*/iu', ' ', $firstPart);
                    $name = trim(preg_replace('/^(?:.+?\s+)?(?:PHARMACIE|PHCIE)\s*/i', '', $firstPart));
                    // phones: extract any numeric groups of length >=6
                    $phones = [];
                    if (preg_match_all('/(\d[\d\s\.\-\/]{5,}\d)/', $line, $m)) {
                        foreach ($m[1] as $grp) {
                            $phones[] = preg_replace('/[\.\-\/]+/', ' ', trim($grp));
                        }
                    }
                    $contact = null;
                    if (count($parts) > 1) {
                        $contact = trim(implode(' / ', array_slice($parts, 1)));
                    }
                    $current = [
                        'nom' => trim($name),
                        'telephones' => $phones,
                        'adresse' => '',
                        'contact' => $contact,
                    ];

                    if (!empty($prefCommune)) {
                        $current['commune'] = $prefCommune;
                    }

                    if ($useInteriorMapping && empty($current['commune']) && !empty($communeQueue)) {
                        $current['commune'] = array_shift($communeQueue);
                    }
                    continue;
                }
            }

            // Address / extra info lines belong to current entry until next header
            if ($current !== null) {
                $current['adresse'] = trim(($current['adresse'] ?? '').' '.rtrim($line, '/'));
            }
        }

        // Flush last
        $flush();

        // Optionally guess ville/commune if present as a last uppercase token in name
            foreach ($entries as &$e) {
            if (array_key_exists('commune', $e)) {
                $e['commune'] = trim((string) $e['commune']);
                if ($e['commune'] === '') {
                    $e['commune'] = null;
                }
            }

            // Only set commune from the pharmacy name if that token matches a known commune
            $tokens = preg_split('/\s+/', $e['nom']);
            $last = end($tokens) ?: '';
            $lastNorm = trim(preg_replace('/[^A-Z0-9\s]/i', '', strtoupper($last)));
            if ($lastNorm !== '' && in_array($lastNorm, array_map('strtoupper', $knownCommunes))) {
                $e['commune'] = $lastNorm;
            }

            // Try to extract medecin from contact or adresse (patterns like "M. NAME" / "M NAME")
            $med = null;
            $searchSource = ($e['contact'] ?? '') . ' ' . ($e['adresse'] ?? '');
            if (preg_match('/\b(MME|M\.?|DR|DOCTEUR)\s+[A-Z][A-Z\s\-]+/i', trim($searchSource), $mm)) {
                $med = trim($mm[0]);
            }
            if ($med) {
                $e['medecin'] = $med;
            }
        }
        unset($e);

        // Assign commune from the most recent section title seen when commune is missing
        $lastSection = null;
        foreach ($entries as &$e) {
            if (!empty($e['commune'])) {
                $lastSection = $e['commune'];
            } elseif (!empty($lastSection)) {
                $e['commune'] = $lastSection;
            }
        }
        unset($e);

        // Pour le format garde intérieur, propager la dernière commune détectée
        // aux lignes pharmacie suivantes si la commune est absente.
        if ($useInteriorMapping) {
            $lastInteriorCommune = null;
            foreach ($entries as &$e) {
                if (!empty($e['commune'])) {
                    $lastInteriorCommune = $e['commune'];
                } elseif (!empty($lastInteriorCommune)) {
                    $e['commune'] = $lastInteriorCommune;
                }
            }
            unset($e);
        }

        return $entries;
    }

    private function isLikelyInteriorCommuneLine(string $line): bool
    {
        $u = strtoupper(trim($line));

        if ($u === '' || strlen($u) < 3 || strlen($u) > 40) {
            return false;
        }

        // Exclure les lignes techniques, en-têtes, dates et contenus pharmacie.
        if (preg_match('/\b(PHARMACIE|PHCIE|TEL|T[ÉE]L|SECTION|SEMAINE|SAMEDI|DIMANCHE|LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|DU|AU)\b/u', $u)) {
            return false;
        }
        if (str_contains($u, '/') || preg_match('/\d/', $u)) {
            // Certaines sections de fin de PDF ont une forme "VILLE-XXX / ...".
            if ($this->detectCommuneFromLineStart($line)) {
                return true;
            }
            return false;
        }

        // Si la ligne matche directement une commune connue, c'est valide.
        if ($this->detectCommuneFromCandidate($line)) {
            return true;
        }

        // Une commune de colonne gauche est en général 1 à 3 mots en majuscules.
        $clean = preg_replace('/[^A-Z\s\-\']/u', ' ', $u);
        $clean = trim(preg_replace('/\s+/', ' ', $clean));
        if ($clean === '') {
            return false;
        }

        $words = preg_split('/\s+/', $clean);
        if (count($words) < 1 || count($words) > 3) {
            return false;
        }

        foreach ($words as $w) {
            if (strlen($w) < 2) {
                return false;
            }
        }

        return true;
    }

    private function normalizeCommuneLabel(string $line): string
    {
        $u = strtoupper(trim($line));
        $u = preg_replace('/[^A-Z\s\-\']/u', ' ', $u);
        return trim(preg_replace('/\s+/', ' ', $u));
    }

    private function isGardeInterieurSource(?string $sourceLabel): bool
    {
        $label = $this->normalizeText($sourceLabel);
        if ($label === '') {
            return false;
        }

        return str_contains($label, 'GARDE INTERIEUR');
    }

    private function detectCommuneFromLineStart(?string $line): ?string
    {
        $lineNorm = $this->normalizeText($line);
        if ($lineNorm === '') {
            return null;
        }

        $communes = $this->getKnownCommunes();
        usort($communes, fn($a, $b) => strlen($b) <=> strlen($a));

        foreach ($communes as $kc) {
            $kcNorm = $this->normalizeText($kc);
            if ($kcNorm === '') {
                continue;
            }

            if ($lineNorm === $kcNorm) {
                return $kc;
            }

            if (str_starts_with($lineNorm, $kcNorm.' ') || str_starts_with($lineNorm, $kcNorm.'-') || str_starts_with($lineNorm, $kcNorm.'/')) {
                return $kc;
            }
        }

        return null;
    }

    private function detectCommuneFromSousSectionLine(?string $line): ?string
    {
        $lineNorm = $this->normalizeText($line);
        if ($lineNorm === '') {
            return null;
        }

        if (!preg_match('/^SOUS\s+SECTION(?:\s+DE)?\s+(.+)$/i', $lineNorm, $m)) {
            return null;
        }

        $tail = trim((string) ($m[1] ?? ''));
        if ($tail === '') {
            return null;
        }

        // Éviter de prendre des libellés de calendrier comme commune.
        if (preg_match('/\d/', $tail)) {
            return null;
        }
        if (preg_match('/\b(LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|SAMEDI|DIMANCHE|SEMAINE|PERMANENCE|MARS|AVRIL|MAI|JUIN|JUILLET|AOUT|SEPTEMBRE|OCTOBRE|NOVEMBRE|DECEMBRE|AU|DU)\b/i', $tail)) {
            return null;
        }

        $tailWordCount = count(array_filter(preg_split('/\s+/', $tail)));
        if ($tailWordCount < 1 || $tailWordCount > 3) {
            return null;
        }

        $detected = $this->detectCommuneFromCandidate($tail);
        if (!empty($detected)) {
            return $detected;
        }

        // fallback si la commune n'existe pas dans la table: prendre le 1er bloc significatif
        $tail = preg_replace('/\s*\/.*$/', '', $tail);
        $tail = preg_replace('/\b(LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|SAMEDI|DIMANCHE|SEMAINE|PERMANENCE)\b.*$/i', '', $tail);
        $tail = trim($tail);
        if ($tail === '') {
            return null;
        }

        return $this->normalizeCommuneLabel($tail);
    }

    private function isLikelyCommuneLabel(?string $label): bool
    {
        $label = $this->normalizeText($label);
        if ($label === '') {
            return false;
        }

        if ($this->detectCommuneFromCandidate($label)) {
            return true;
        }

        if (preg_match('/\d/', $label)) {
            return false;
        }

        if (preg_match('/\b(LUNDI|MARDI|MERCREDI|JEUDI|VENDREDI|SAMEDI|DIMANCHE|SEMAINE|PERMANENCE|MARS|AVRIL|MAI|JUIN|JUILLET|AOUT|SEPTEMBRE|OCTOBRE|NOVEMBRE|DECEMBRE|AU|DU)\b/i', $label)) {
            return false;
        }

        $words = array_values(array_filter(preg_split('/\s+/', $label)));
        if (count($words) < 1 || count($words) > 3) {
            return false;
        }

        foreach ($words as $w) {
            if (strlen($w) < 2) {
                return false;
            }
        }

        return true;
    }

}


