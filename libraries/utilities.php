<?php

function trace($object, $log_to_file = true) {
    $message = print_r($object, true);

    if ($log_to_file) {
        $date = date('Y-m-d');
        $date_time = date('Y-m-d H:i:s');
        error_log("{$date_time}: {$message}\n", 3, "logs/{$date}.log");
    }
    else {
        print_r($object);
    }

}

function redirect_to_404_page() {
    $module = new Module();
    $module->show_404_page();
}

function redirect_to_error_page() {
    $module = new Module();
    $module->show_error_page();
}

function full_url($request = '') {
    return BASE_URL . $request;
}

function theme_url($request) {
    return THEME_URL . $request;
}

function redirect($url) {
    header('Location: ' . $url);
}

?>