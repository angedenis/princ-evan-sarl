<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$offset = $argv[1] ?? 0;
$limit = $argv[2] ?? 1000;
$days = $argv[3] ?? 30;
$min = $argv[4] ?? 2;
$offset = (int)$offset; $limit = (int)$limit; $days = (int)$days; $min = (int)$min;

$svc = $app->make(\App\Services\SogemadAiService::class);
$res = $svc->queryAssuresRepeatedMedication($days, $min);

$full = $res['full_rows'] ?? [];
$total = count($full);
$sliced = array_slice($full, $offset, $limit);

$out = [
    'intent' => $res['intent'] ?? 'repeated_medication',
    'human' => $res['human'] ?? '',
    'rows' => $sliced,
    'full_rows' => $full,
    'columns' => $res['columns'] ?? [],
    'reliable' => $res['reliable'] ?? false,
    'summary' => $res['summary'] ?? [],
    'has_more' => $offset + count($sliced) < $total,
    'total_rows' => $total,
];

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
