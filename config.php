<?php

define('DEFUALT_REQUEST', 'home');

define('ENVIRONMENT', 'development'); // development, production
// define('ENVIRONMENT', 'production');

if (ENVIRONMENT == 'development') {
    define('BASE_URL', 'http://localhost/growth/');
    // define('BASE_URL', 'http://192.168.1.46/growth/');
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'growth');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');
}
else if (ENVIRONMENT == 'production') {
    define('BASE_URL', 'https://growth.devcamp.studio/');
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'devcamps_growth');
    define('DB_USERNAME', 'devcamps_growth');
    define('DB_PASSWORD', 'Pjw1f23%1');
}

define('THEME', '2305');
define('THEME_PATH', 'themes/' . THEME . '/');
define('THEME_URL', BASE_URL . THEME_PATH);

define('REQUEST_TIMEOUT', 5000);

define('TREE_AGE', 30);

define('NUM_TREE', 25);
define('SEED_AREA', ['x'=>292, 'y'=>96, 'w'=>287, 'h'=>216]);

?>