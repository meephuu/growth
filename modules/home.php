<?php
require_once('libraries/module.php');


class Home extends Module {
    function __construct() {
        parent::__construct();
    }
    
    function on_index() {
        if ($this->is_log_in()) {
            redirect(full_url('board'));
        }
        else {
            $this->on_intro();
        }
    } 

    function on_dashboard() { // TODO: ลบทิ้งถ้ามีบอร์ดแล้ว
        if ($this->is_log_in()) {
            require_once(THEME_PATH . 'views/home/dashboard.php');
        }
        else {
            redirect(full_url('user/log-in'));
        }
    }

    function on_intro() {
        require_once(THEME_PATH . 'views/home/intro.php');
    }
}    
?>