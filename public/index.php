<?php
declare(strict_types=1);

use App\Core\App;

session_start();

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/bootstrap.php';

$app = new App();
$app->run();

