<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\Api\SogemadAiController as ApiController;

$payload = [
    'threshold' => 3,
    'days' => 7,
    // optional start/end can be passed; include them to match user's dates
    'start' => '2025-12-13',
    'end' => '2025-12-20',
    'limit' => 1000,
];

$req = Request::create('/api/sogemad/assures/consultations_threshold', 'POST', $payload);
$controller = new ApiController();
$res = $controller->assuresConsultationsThreshold($req);
echo $res->getContent();
