<?php
require_once('libraries/module.php');

class User extends Module {
    function __construct() {
        parent::__construct();
    }
    
    function on_index() {

    } 

    function on_log_in() {
        if ($this->is_log_in()) {
            redirect(full_url());
        }
        else {
            $this->menu = null; // ถ้าไม่อยากให้มีเมนู
            require_once(THEME_PATH . 'views/user/log-in.php');
        }
    }

    function on_log_in_submit() {
        $result = [];

        if (empty($_POST['Username'])) {
            $result['invalidElementId'][] = 'Username';
        }
        if (empty($_POST['Password'])) {
            $result['invalidElementId'][] = 'Password';
        }

        if (!empty($result['invalidElementId'])) {
            $result['success'] = false;
            $result['title'] = 'Error';
            $result['body'] = 'Please fill your all required fields.';
        }
        else {
            $sql = "
                SELECT *
                FROM user
                WHERE Username = ? AND Password = MD5(?)
            ";
            $user = $this->db->select_first_row($sql, [$_POST['Username'], $_POST['Password']]);
            if (empty($user)) {
                $result['success'] = false;
                $result['title'] = 'Error';
                $result['body'] = 'Invalid username or password.';
                $result['invalidElementId'][] = 'Username';
                $result['invalidElementId'][] = 'Password';
            }
            else {
                $_SESSION['UserID'] = $user->UserID;
                $result['success'] = true;
                // $result['title'] = 'Success';
                // $result['body'] = 'Welcome.';
                $result['redirect'] = full_url();
            }
        
        }
        $json = json_encode($result);
        echo($json);
    }

    function on_sign_up() {
        if ($this->is_log_in()) {
            redirect(full_url());
        }
        else {
            $this->menu = null;
            require_once(THEME_PATH . 'views/user/sign-up.php');
        }
    }

    function on_sign_up_submit() {
        $result = [];

        if (empty($_POST['Username'])) {
            $result['invalidElementId'][] = 'Username';
        }
        if (empty($_POST['Password'])) {
            $result['invalidElementId'][] = 'Password';
        }
        if (empty($_POST['ConfirmPassword'])) {
            $result['invalidElementId'][] = 'ConfirmPassword';
        }
        

        if (!empty($result['invalidElementId'])) {
            $result['success'] = false;
            $result['title'] = 'Error';
            $result['body'] = 'Please fill your all required fields.';
        }

        else if ($_POST['Password'] != $_POST['ConfirmPassword']) {
            $result['invalidElementId'][] = 'Password';
            $result['invalidElementId'][] = 'ConfirmPassword';
            $result['success'] = false;
            $result['title'] = 'Error';
            $result['body'] = 'Password does not match.';
        }

        else {
            $sql = "
                SELECT *
                FROM User
                WHERE Username = ?
            ";
            $user = $this->db->select_first_row($sql, [$_POST['Username']]);
            trace($user);
            if (!empty($user)) {
                $result['success'] = false;
                $result['title'] = 'Error';
                $result['body'] = 'This username has been taken.';
                $result['invalidElementId'][] = 'Username';
            }
            else {
                $sql = "
                    INSERT INTO user (Username, Password)
                    VALUES (?, MD5(?))
                ";
                $new_user_id = $this->db->insert($sql, [$_POST['Username'], $_POST['Password']]);
                trace($new_user_id);
                // if (empty($new_user_id)) {
                //     $result['success'] = false;
                //     $result['title'] = 'Error';
                //     $result['body'] = 'This username has been taken.';
                //     $result['invalidElementId'][] = 'Username';
                // }
                // else {
                    $result['success'] = true;
                    $result['title'] = 'Success';
                    $result['body'] = 'Sign up Success. Please log in again.';
                    $result['redirect'] = full_url('user/log-in');
                // }
            }
        }
        // trace($result);
        $json = json_encode($result);
        echo($json);
    }

    function on_log_out() {
        session_destroy();
        redirect(full_url('home/intro'));
    }

    function on_edit($user_id) {
        echo("User > Edit > {$user_id}");
    }
}
