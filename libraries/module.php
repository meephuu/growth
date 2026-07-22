<?php

require_once('libraries/database.php');

class Module
{
    protected $db;
    protected $menu;    // public, protected, private
    
    function __construct()
    {
        // $this->load_text_array('share');

        $this->db = new Database(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

        if ($this->db->is_connect_error()) {
            $this->show_error_page();
        }

        if ($this->is_log_in()) {
            require_once(THEME_PATH . 'components/menu-user.php');
        }
        else {
            require_once(THEME_PATH . 'components/menu-guest.php');
        }
    }

    protected function load_text_array($file)
    {
        require(THEME_PATH . "Language/{$_SESSION['Language']}/{$file}-{$_SESSION['Language']}.php");

    }

    public function show_404_page() {
        header('HTTP/1.0 404 Not Found');
        require_once(THEME_PATH . 'views/404.php');
        exit();
    }

    public function show_error_page() {
        require_once(THEME_PATH . 'views/error.php');
        exit();
    }

    protected function is_log_in() {
        if (empty($_SESSION['UserID'])) {
            return false;
        }
        else {
            return true;
        }
    }

}

?>