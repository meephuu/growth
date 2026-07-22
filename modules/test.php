<?php
require_once('libraries/module.php');


class Test extends Module {
    public function __construct() {
        parent::__construct();
        $this->load_text_array('test');
    }

    public function on_index() {
        exit('Test::on_index');
    }

    public function on_trace($a) {
        trace($a);
    }

    public function on_language() {
        // echo($this->text_array['title']);
        // echo($this->text_array['submit']);
    }

    public function on_list_user() {
        $sql = "
            SELECT *
            FROM user
            WHERE UserID < ?
        ";
        $result = $this->db->select($sql, [3]);
        // $result = $this->db->select($sql);
        if ($result->num_rows <= 0) {
            echo('No user found');
        }
        else {
            while ($row = $result->fetch_object()) {
                trace($row, false);
                echo('<br>');
            }
        }
    }

    public function on_find_user($username) {
        $sql = "
            SELECT *
            FROM user
            WHERE Username = ?
        ";
        $result = $this->db->select_first_row($sql, [$username]);
        if (empty($result)) {
            echo('User not found');
        }
        else {
            print_r($result);
        }
    }

    public function on_count_user() {
        $sql = "
            SELECT COUNT(UserID) AS NumUser
            FROM user
        ";
        $num_user = $this->db->select_column_in_first_row($sql, 'NumUser');
        if (empty($num_user)) {
            echo('User not found');
        }
        else {
            echo($num_user);
        }
    }
    
    public function on_quiz($username) {
        $sql = "
            SELECT Email
            FROM user
            WHERE Username = ?
        ";
        $email = $this->db->select_column_in_first_row($sql, 'Email', [$username]);
        if (empty($email)) {
            echo('User not found');
        }
        else {
            echo($email);
        }
    }

    public function on_insert_user($username, $password, $email) {
        $sql = "
            INSERT INTO user (Username, Password, Email)
            VALUES (?, ?, ?)
        ";
        $new_user_id = $this->db->insert($sql, [$username, $password, $email]);
        if (empty($new_user_id)) {
            echo('Insert failed');
        }
        else {
            echo("New User id is {$new_user_id}");
        }
    }

    public function on_change_password($user_id, $password) {
        $sql = "
            UPDATE user
            SET Password = ?
            WHERE UserID = ?
        ";
        $affected_rows = $this->db->update($sql, [$password, $user_id]);
        if (empty($affected_rows)) {
            echo('Update failed');
        }
        else {
            echo("{$affected_rows} rows updated");
        }
    }

    public function on_delete_user($user_id) {
        $sql = "
            DELETE FROM user
            WHERE UserID = ?
        ";
        $affected_rows = $this->db->update($sql, [$user_id]);
        if (empty($affected_rows)) {
            echo('Delete failed');
        }
        else {
            echo("{$affected_rows} rows deleted");
        }
    }

    public function on_form() {
        require_once(THEME_PATH . 'views/test/form.php');
    }

    public function on_form_submit() {
        require_once(THEME_PATH . 'views/test/form-submit.php');
    }
    
    public function on_ajax_load_data() {
        require_once(THEME_PATH . 'views/test/ajax-load-data.php');
    }

    public function on_ajax_load_more_data() {
        // for ($i = 0; $i < 5000000; $i++) {}
        $result = [];
        $result['success'] = true;
        $result['data'] = 'blablabla';
        $json = json_encode($result);
        echo($json);
    }

    public function on_ajax_form() {
        require_once(THEME_PATH . 'views/test/ajax-form.php');
    }

    public function on_ajax_form_submit() {
        // trace($_POST, false);
        // echo('<hr>');
        // for ($i = 0; $i < 300000000; $i++) {}
        $result = [];

        if (empty($_POST['Data1'])) {
            $result['invalidElementId'][] = 'Data1';
        }
        if (empty($_POST['Data2'])) {
            $result['invalidElementId'][] = 'Data2';
        }
        if (empty($_POST['Data3'])) {
            $result['invalidElementId'][] = 'Data3';
        }
        if (empty($_POST['Option'])) {
            $result['invalidElementId'][] = 'Option';
        }
        if (empty($_POST['Agree'])) {
            $result['invalidElementId'][] = 'Agree';
        }

        if (!empty($result['invalidElementId'])) {
            $result['success'] = false;
            $result['title'] = 'Error';
            $result['body'] = 'Please fill your all required fields.';
        }
        else {
            trace($_POST);
            $result['success'] = true;
            $result['title'] = 'Success';
            $result['body'] = 'Your data has been save.';
        }
        trace($result);
        $json = json_encode($result);
        echo($json);
    }

    public function on_bootstrap() {
        require_once(THEME_PATH . 'views/test/bootstrap.php');
    }

}


?>