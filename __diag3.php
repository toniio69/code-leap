<?php

// Full HTTP simulation of GET /settings/profile

use App\Models\User;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$request = Request::create('/settings/profile', 'GET');
app()->instance('request', $request);
$request->setLaravelSession(app('session.store'));
$guard = auth()->guard('web');
$guard->setRequest($request);
$guard->login(User::first());

$t = microtime(true);
$response = $kernel->handle($request);
echo 'STATUS ', $response->getStatusCode(), ' TOOK ', round(microtime(true) - $t, 2), 's LEN ', strlen($response->getContent()), PHP_EOL;
if ($response->getStatusCode() >= 500) {
    $c = $response->getContent();
    $i = strpos($c, 'MultipleRootElementsDetected');
    if ($i !== false) {
        echo $c, PHP_EOL;
    }
    $j = strpos($c, 'Message:');
    if ($j !== false) {
        echo substr($c, $j, 400), PHP_EOL;
    }
}
$kernel->terminate($request, $response);
