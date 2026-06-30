<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
Auth::loginUsingId(1);
$response = app(App\Http\Controllers\ProjectController::class)->index();
var_dump(get_class($response));
echo "\n";
if (method_exists($response, 'render')) {
    $html = $response->render();
    file_put_contents('storage/projects-rendered.html', $html);
    echo "rendered\n";
} else {
    echo "no render method\n";
}
