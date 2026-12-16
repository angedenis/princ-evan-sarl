<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\SogemadAiController;

// Simulate the exact payload the frontend sent (intent-driven)
$payload = [
    'intent' => 'too_many_consults',
    'human' => "Assurés >3 consultations — période: 2025-12-13 → 2025-12-20",
    'offset' => 0,
    'limit' => 1000,
    'summary' => ['threshold' => 3, 'days' => 7, 'start' => '2025-12-13', 'end' => '2025-12-20']
];

$req = Request::create('/api/sogemad/query', 'POST', $payload);
$controller = new SogemadAiController();
$res = $controller->query($req);
echo $res->getContent();
