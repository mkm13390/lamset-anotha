<?php
// Recovery for a supplied legacy installation with no artisan file.
require $argv[1].'/vendor/autoload.php';
$app = require $argv[1].'/bootstrap/app.php';
$app->handleCommand(new Symfony\Component\Console\Input\ArrayInput(['command' => 'up']));
