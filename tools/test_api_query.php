<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\SogemadAiController;

// prepare request payload similar to frontend
$payload = ['message' => "Assurés mêmes médicaments répétés — période: 2025-11-20 → 2025-12-20", 'offset' => 10, 'limit' => 1000];
$req = Request::create('/api/sogemad/query', 'POST', $payload);
$controller = new SogemadAiController();
$res = $controller->query($req);
// $res is Illuminate\Http\JsonResponse
echo $res->getContent();
