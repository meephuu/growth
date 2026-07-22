<?php

function find_max($vars = null) {
    $arg_array = func_get_args();
    print_r($arg_array);

    $max = null;
    for ($i = 0; $i < count($arg_array); $i++) {
        if ($i == 0) {
            $max = $arg_array[$i];
        }
        else if ($arg_array[$i] > $max) {
            $max = $arg_array[$i];
        }
    }
    return $max;
}

// echo(find_max());
$a = [10, 20, 15, 18];
echo(call_user_func_array('find_max', $a));

?>