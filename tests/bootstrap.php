<?php

use Kirby\Cms\App;

error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

// Registers the plugin with its option defaults and loads the Updater class
require_once __DIR__ . '/../index.php';

// Keeps Kirby from registering its own error handlers in each test
App::$enableWhoops = false;
