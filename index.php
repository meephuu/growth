<?php
session_start();

require_once('config.php');
require_once('libraries/utilities.php');

$_SESSION['Language'] = 'thai';

if (empty($_GET['request'])) {
    $request = DEFUALT_REQUEST;
}
else {
    $request = $_GET['request'];
}

$request_array = explode('/', $request);
// print_r($request_array);

$class = str_replace('-', '', $request_array[0]);
if (empty($request_array[1])) {
    $method = 'on_index';
}
else {
    $method = 'on_' . str_replace('-', '_', $request_array[1]);
}

$argument_array = array_slice($request_array, 2);

if (!file_exists("modules/{$class}.php")) {
    trace("404 - Module not found ({$class})");
    redirect_to_404_page();
}

require_once("modules/{$class}.php");
if (!class_exists($class)) {
    trace("404 - Class not exist ({$class})");
    redirect_to_404_page();
}

$module = new $class();

if (!method_exists($module, $method)) {
    trace("404 - Method not exist ({$class}::{$method})");
    redirect_to_404_page();
}

try {
    call_user_func_array([$module, $method], $argument_array);
}
catch (Error $error) {
    trace("Error while call_user_func_array: {$request}: {$error}");
    redirect_to_error_page();
}

?>