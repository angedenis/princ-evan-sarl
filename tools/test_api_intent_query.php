<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\SogemadAiController;

$payload = [
    'intent' => 'repeated_medication',
    'summary' => ['days' => 30, 'min_repeats' => 2],
    'offset' => 10,
    'limit' => 1000,
];

$req = Request::create('/api/sogemad/query', 'POST', $payload);
$controller = new SogemadAiController();
$res = $controller->query($req);
echo $res->getContent();
