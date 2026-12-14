<?php

define('BASE_PATH', dirname(__DIR__));

$config = require BASE_PATH . '/config/web.php';

require BASE_PATH . '/core/app.php';

run($config);
