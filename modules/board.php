<?php
require_once('libraries/module.php');


class Board extends Module {
    function __construct() {
        parent::__construct();
    }

    function on_index() {
        if ($this->is_log_in()) {

            $to_do_list_task_array = [];

            $sql = "
                SELECT TaskID, TaskName, DueDate, OrderID, task.LabelID, label.LabelName
                FROM task LEFT JOIN label ON task.LabelID = label.LabelID
                WHERE UserID = ? AND ListID = 1
                ORDER BY OrderID ASC
            ";
            $to_do_list_task_array = $this->db->select($sql, [$_SESSION['UserID']]);


            $in_progress_task_array = [];

            $sql = "
                SELECT TaskID, TaskName, DueDate, OrderID, task.LabelID, label.LabelName
                FROM task LEFT JOIN label ON task.LabelID = label.LabelID
                WHERE UserID = ? AND ListID = 2
                ORDER BY OrderID ASC
            ";
            $in_progress_task_array = $this->db->select($sql, [$_SESSION['UserID']]);


            $completed_task_array = [];

            $sql = "
                SELECT TaskID, TaskName, DueDate, OrderID, task.LabelID, label.LabelName
                FROM task LEFT JOIN label ON task.LabelID = label.LabelID
                WHERE UserID = ? AND ListID = 3 AND DatePlant IS NULL
                ORDER BY OrderID ASC
            ";
            $completed_task_array = $this->db->select($sql, [$_SESSION['UserID']]);


            $planted_task_array = [];

            $sql = "
                SELECT TaskID, TaskName, DueDate, OrderID, task.LabelID, label.LabelName
                FROM task LEFT JOIN label ON task.LabelID = label.LabelID
                WHERE UserID = ? AND ListID = 3 AND DatePlant > DATE_ADD(now(), INTERVAL -? DAY)
                ORDER BY OrderID ASC
            ";
            $planted_task_array = $this->db->select($sql, [$_SESSION['UserID'], TREE_AGE]);


            require_once(THEME_PATH . 'views/board/board.php');
        } else {
            redirect(full_url('user/log-in'));
        }
    }

    function on_add_task() {
        if (!$this->is_log_in()) {
            redirect(full_url('user/log-in'));
            return;
        }
        $result = [];
        $result['success'] = true;
        require_once(THEME_PATH . 'views/board/add-task.php');
        $json = json_encode($result);
        echo ($json);
    }

    function on_add_task_submit() {
        trace($_POST);
        $result = [];

        if (empty($_POST['TaskName'])) {
            $result['invalidElementId'][] = 'TaskName';
        }

        if (!empty($result['invalidElementId'])) {
            $result['success'] = false;
        } else {
            if (empty($_POST['DueDate'])) {
                $due_date = null;   
            }
            else {
                $due_date = $_POST['DueDate'];
            }
            $sql = "
                INSERT INTO task (TaskName, DueDate, LabelID, UserID)
                VALUES (?, ?, ?, ?)
            ";
            $new_task_id = $this->db->insert($sql, [$_POST['TaskName'], $due_date, $_POST['LabelID'], $_SESSION['UserID']]);
            if (empty($new_task_id)) {
                trace('Insert task failed');
                trace($_POST);
                trace($_SESSION['UserID']);
            } else {
                $sql = "
                    UPDATE task
                    SET OrderID = TaskID
                    WHERE TaskID = ?
                ";
                $affected_rows = $this->db->update($sql, [$new_task_id]);
                $result['success'] = true;
                $result['redirect'] = full_url('board');
            }

            // $sql = "
            //     SELECT *
            //     FROM user
            //     WHERE Username = ? AND Password = MD5(?)
            // ";
            // $user = $this->db->select_first_row($sql, [$_POST['Username'], $_POST['Password']]);
            // if (empty($user)) {
            //     $result['success'] = false;
            //     $result['title'] = 'Error';
            //     $result['body'] = 'Invalid username or password.';
            //     $result['invalidElementId'][] = 'Username';
            //     $result['invalidElementId'][] = 'Password';
            // }
            // else {
            //     $_SESSION['UserID'] = $user->UserID;
            //     $result['success'] = true;
            //     // $result['title'] = 'Success';
            //     // $result['body'] = 'Welcome.';
            //     $result['redirect'] = full_url();
            // }
        }
        $json = json_encode($result);
        echo ($json);
    }

    function on_edit_task($task_id) {
        if (!$this->is_log_in()) {
            redirect(full_url('user/log-in'));
            return;
        }
        $result = [];
        $sql = "
            SELECT TaskID, TaskName, DueDate, ListID, LabelID
            FROM task
            WHERE TaskID = ?
        ";
        $task = $this->db->select_first_row($sql, [$task_id]);
        if ($task) {
            $result['success'] = true;
            require_once(THEME_PATH . 'views/board/edit-task.php');  
        } else {          
            $result['success'] = false;
            $result['title'] = 'No task found';
            $result['body'] = 'No task found'; // TODO: แต่งคำ
        }
        $json = json_encode($result);
        echo ($json);
    }

    function on_edit_task_submit() {
        $result = [];

        if (empty($_POST['TaskName'])) {
            $result['invalidElementId'][] = 'TaskName';
        }

        if (!empty($result['invalidElementId'])) {
            $result['success'] = false;
        } else {
            // $sql = "
            //     UPDATE task
            //     SET 
            //         TaskName = ?,
            //         Duedate = ?,
            //         LabelID = ?,
            //         ListID = ? 
            //     WHERE TaskID = ? AND UserID = ?;
            // ";
            // $affected_rows = $this->db->update($sql, [$_POST['TaskName'], $_POST['DueDate'], $_POST['LabelID'], $_POST['ListID'], $_POST['TaskID'], $_SESSION['UserID']]);
            $sql = "
                UPDATE task
                SET 
                    TaskName = ?,
                    Duedate = ?,
                    LabelID = ?
                WHERE TaskID = ? AND UserID = ?;
            ";
            $affected_rows = $this->db->update($sql, [$_POST['TaskName'], $_POST['DueDate'], $_POST['LabelID'], $_POST['TaskID'], $_SESSION['UserID']]);
            trace($affected_rows);
            // if (empty($affected_rows)) {
            //     trace('update task failed');
            //     trace($_POST);
            //     trace($_SESSION['UserID']);
            // }
            $result['success'] = true;
            $result['redirect'] = full_url('board');
        }
        $json = json_encode($result);
        echo ($json);
    }

    function on_delete_task($task_id) {
        if (!$this->is_log_in()) {
            redirect(full_url('user/log-in'));
            return;
        }

        $sql = "
            DELETE FROM task WHERE TaskID = ? AND UserID = ?
        ";
        $affected_rows = $this->db->delete($sql, [$task_id, $_SESSION['UserID']]);
        // trace($affected_rows);
        // $result['success'] = true;
        // $result['redirect'] = full_url('board');

        // $json = json_encode($result);
        // echo($json);
        redirect(full_url('board'));
    }

    function on_move_task($current_task_id, $target_list_element_id, $source_list_element_id, $sibling_task_id) {
        echo $current_task_id, $target_list_element_id, $source_list_element_id, $sibling_task_id, '<hr>';
        if ($target_list_element_id == $source_list_element_id) {

            $current_order_id = $this->get_order_id($current_task_id);
            $sibling_order_id = $this->get_order_id($sibling_task_id);
            echo $current_order_id, '->', $sibling_order_id, '<hr>';

            if ($sibling_order_id == null) {
                $sql = "
                    SELECT OrderID
                    FROM task JOIN list ON task.ListID = list.ListID
                    WHERE UserID = ? AND list.ElementID = ? AND OrderID > ?
                    ORDER BY OrderID
                ";
                $order_id_array = $this->db->select($sql, [$_SESSION['UserID'], $target_list_element_id, $current_order_id]);
                print_r($order_id_array);
                // echo count($order_id_array);
                $new_order_id = $current_order_id;
                for ($i=0; $i<count($order_id_array); $i++) {
                    // echo $order_id_array[$i]->OrderID . '<br>';
                    
                    $last_order_id = $order_id_array[$i]->OrderID;
                    $sql = "
                        UPDATE task SET OrderID = ?
                        WHERE UserID = ? AND OrderID = ?
                    ";
                    $this->db->update($sql, [$new_order_id, $_SESSION['UserID'], $order_id_array[$i]->OrderID]);
                    // echo $sql . '<br>';
                    $new_order_id = $order_id_array[$i]->OrderID;
                }
                $sql = "
                    UPDATE task SET OrderID = ?
                    WHERE UserID = ? AND TaskID = ?
                ";
                $this->db->update($sql, [$last_order_id, $_SESSION['UserID'], $current_task_id]);
                // echo $sql . '<br>';
            }
            else if ($current_order_id < $sibling_order_id) {
                $sql = "
                    SELECT OrderID
                    FROM task JOIN list ON task.ListID = list.ListID
                    WHERE UserID = ? AND list.ElementID = ? AND OrderID > ? AND OrderID < ?
                    ORDER BY OrderID
                ";
                $order_id_array = $this->db->select($sql, [$_SESSION['UserID'], $target_list_element_id, $current_order_id, $sibling_order_id]);
                print_r($order_id_array);
                // echo count($order_id_array);
                $new_order_id = $current_order_id;
                for ($i=0; $i<count($order_id_array); $i++) {
                    // echo $order_id_array[$i]->OrderID . '<br>';
                    
                    $last_order_id = $order_id_array[$i]->OrderID;
                    $sql = "
                        UPDATE task SET OrderID = ?
                        WHERE UserID = ? AND OrderID = ?
                    ";
                    $this->db->update($sql, [$new_order_id, $_SESSION['UserID'], $order_id_array[$i]->OrderID]);
                    // echo $sql . '<br>';
                    $new_order_id = $order_id_array[$i]->OrderID;
                }
                $sql = "
                    UPDATE task SET OrderID = ?
                    WHERE UserID = ? AND TaskID = ?
                ";
                $this->db->update($sql, [$last_order_id, $_SESSION['UserID'], $current_task_id]);
                // echo $sql . '<br>';
            }
            else {
                $sql = "
                    SELECT OrderID
                    FROM task JOIN list ON task.ListID = list.ListID
                    WHERE UserID = ? AND list.ElementID = ? AND OrderID >= ? AND OrderID < ?
                    ORDER BY OrderID DESC
                ";
                $order_id_array = $this->db->select($sql, [$_SESSION['UserID'], $target_list_element_id, $sibling_order_id, $current_order_id]);
               // print_r($order_id_array); exit;
                // echo count($order_id_array);
                $new_order_id = $current_order_id;
                for ($i=0; $i<count($order_id_array); $i++) {
                    // echo $order_id_array[$i]->OrderID . '<br>';
                    
                    $last_order_id = $order_id_array[$i]->OrderID;
                    $sql = "
                        UPDATE task SET OrderID = ?
                        WHERE UserID = ? AND OrderID = ?
                    ";
                    $this->db->update($sql, [$new_order_id, $_SESSION['UserID'], $order_id_array[$i]->OrderID]);
                    // echo $sql . '<br>';
                    $new_order_id = $order_id_array[$i]->OrderID;
                }
                $sql = "
                    UPDATE task SET OrderID = ?
                    WHERE UserID = ? AND TaskID = ?
                ";
                $this->db->update($sql, [$last_order_id, $_SESSION['UserID'], $current_task_id]);
                // echo $sql . '<br>';
            }

        }
        else {
            $sql = "
                SELECT ListID
                FROM list
                WHERE ElementID = ?
            ";
            $target_list_id = $this->db->select_column_in_first_row($sql, 'ListID', [$target_list_element_id]);
            $current_order_id = $this->get_order_id($current_task_id);
            $sibling_order_id = $this->get_order_id($sibling_task_id);
            echo $current_order_id, '->', $sibling_order_id, '<hr>';

            if ($sibling_order_id == null) {
                $sql = "
                    SELECT OrderID
                    FROM task JOIN list ON task.ListID = list.ListID
                    WHERE UserID = ? AND list.ElementID = ? AND OrderID > ?
                    ORDER BY OrderID
                ";
                $order_id_array = $this->db->select($sql, [$_SESSION['UserID'], $target_list_element_id, $current_order_id]);
                print_r($order_id_array);
                // echo count($order_id_array);
                $new_order_id = $current_order_id;
                if (count($order_id_array) > 0) {
                    for ($i=0; $i<count($order_id_array); $i++) {
                        // echo $order_id_array[$i]->OrderID . '<br>';
                        
                        $last_order_id = $order_id_array[$i]->OrderID;
                        $sql = "
                            UPDATE task SET OrderID = ?
                            WHERE UserID = ? AND OrderID = ?
                        ";
                        $this->db->update($sql, [$new_order_id, $_SESSION['UserID'], $order_id_array[$i]->OrderID]);
                        // echo $sql . '<br>';
                        $new_order_id = $order_id_array[$i]->OrderID;
                    }
                    $sql = "
                        UPDATE task SET OrderID = ? , ListID = ?
                        WHERE UserID = ? AND TaskID = ?
                    ";
                    $this->db->update($sql, [$last_order_id, $target_list_id, $_SESSION['UserID'], $current_task_id]);
                }
                else {
                    $sql = "
                        UPDATE task SET ListID = ?
                        WHERE UserID = ? AND TaskID = ?
                    ";
                    $this->db->update($sql, [$target_list_id, $_SESSION['UserID'], $current_task_id]);
                }
                // echo $sql . '<br>';
            }
            else if ($current_order_id < $sibling_order_id) {
                $sql = "
                    SELECT OrderID
                    FROM task JOIN list ON task.ListID = list.ListID
                    WHERE UserID = ? AND list.ElementID = ? AND OrderID > ? AND OrderID < ?
                    ORDER BY OrderID
                ";
                $order_id_array = $this->db->select($sql, [$_SESSION['UserID'], $target_list_element_id, $current_order_id, $sibling_order_id]);
                print_r($order_id_array);
                // echo count($order_id_array);
                $new_order_id = $current_order_id;
                if (count($order_id_array) > 0) {
                    for ($i=0; $i<count($order_id_array); $i++) {
                        // echo $order_id_array[$i]->OrderID . '<br>';
                        
                        $last_order_id = $order_id_array[$i]->OrderID;
                        $sql = "
                            UPDATE task SET OrderID = ?
                            WHERE UserID = ? AND OrderID = ?
                        ";
                        $this->db->update($sql, [$new_order_id, $_SESSION['UserID'], $order_id_array[$i]->OrderID]);
                        // echo $sql . '<br>';
                        $new_order_id = $order_id_array[$i]->OrderID;
                    }
                    $sql = "
                        UPDATE task SET OrderID = ? , ListID = ?
                        WHERE UserID = ? AND TaskID = ?
                    ";
                    $this->db->update($sql, [$last_order_id, $target_list_id, $_SESSION['UserID'], $current_task_id]);
                    // echo $sql . '<br>';
                }
                else {
                    $sql = "
                        UPDATE task SET ListID = ?
                        WHERE UserID = ? AND TaskID = ?
                    ";
                    $this->db->update($sql, [$target_list_id, $_SESSION['UserID'], $current_task_id]);
                    // echo $sql . '<br>';
                }
            }
            else {
                $sql = "
                    SELECT OrderID
                    FROM task JOIN list ON task.ListID = list.ListID
                    WHERE UserID = ? AND list.ElementID = ? AND OrderID >= ? AND OrderID < ?
                    ORDER BY OrderID DESC
                ";
                $order_id_array = $this->db->select($sql, [$_SESSION['UserID'], $target_list_element_id, $sibling_order_id, $current_order_id]);
               // print_r($order_id_array); exit;
                // echo count($order_id_array);
                $new_order_id = $current_order_id;
                if (count($order_id_array) > 0) {
                    for ($i=0; $i<count($order_id_array); $i++) {
                        // echo $order_id_array[$i]->OrderID . '<br>';
                        
                        $last_order_id = $order_id_array[$i]->OrderID;
                        $sql = "
                            UPDATE task SET OrderID = ?
                            WHERE UserID = ? AND OrderID = ?
                        ";
                        $this->db->update($sql, [$new_order_id, $_SESSION['UserID'], $order_id_array[$i]->OrderID]);
                        // echo $sql . '<br>';
                        $new_order_id = $order_id_array[$i]->OrderID;
                    }
                    $sql = "
                        UPDATE task SET OrderID = ? , ListID = ?
                        WHERE UserID = ? AND TaskID = ?
                    ";
                    $this->db->update($sql, [$last_order_id, $target_list_id, $_SESSION['UserID'], $current_task_id]);
                    // echo $sql . '<br>';
                }
                else {
                    $sql = "
                        UPDATE task SET ListID = ?
                        WHERE UserID = ? AND TaskID = ?
                    ";
                    $this->db->update($sql, [$target_list_id, $_SESSION['UserID'], $current_task_id]); 
                }
            }
        }

        if ($target_list_element_id == 'completed' && $source_list_element_id != 'completed') {
            $tree_type_id = rand(1, NUM_TREE);
            $position_x = rand(SEED_AREA['x'], SEED_AREA['x'] + SEED_AREA['w']);
            $position_y = rand(SEED_AREA['y'], SEED_AREA['y'] + SEED_AREA['h']);
            
            $sql = "
                UPDATE task SET TreeTypeID = ? , PositionX = ? , PositionY = ?
                WHERE UserID = ? AND TaskID = ?
            ";
            $this->db->update($sql, [$tree_type_id, $position_x, $position_y ,$_SESSION['UserID'], $current_task_id]);
        }
        else if ($target_list_element_id != 'completed' && $source_list_element_id == 'completed') {
            $sql = "
                UPDATE task SET TreeTypeID = NULL , PositionX = NULL , PositionY = NULL
                WHERE UserID = ? AND TaskID = ?
            ";
            $this->db->update($sql, [$_SESSION['UserID'], $current_task_id]);
        }
        redirect(full_url('board'));
    }

    function get_order_id($task_id) {
        $sql = "
            SELECT OrderID
            FROM task
            WHERE UserID = ? AND TaskID = ?
        ";
        return $this->db->select_column_in_first_row($sql, 'OrderID', [$_SESSION['UserID'], $task_id]);
    }

    function on_get_tree() {
        if ($this->is_log_in()) {
            $tree_array = [];

            $sql = "
                SELECT TreeTypeID, PositionX, PositionY
                FROM task
                WHERE UserID = ? AND DatePlant > DATE_ADD(now(), INTERVAL -? DAY)  
                ORDER BY PositionY ASC, PositionX ASC
            ";
            $tree_array = $this->db->select($sql, [$_SESSION['UserID'], TREE_AGE]);

            $sql = "
                SELECT TaskID, TreeTypeID, PositionX, PositionY
                FROM task
                WHERE UserID = ? AND ListID = 3 AND DatePlant IS NULL  
                ORDER BY PositionY ASC, PositionX ASC
            ";
            $seed_array = $this->db->select($sql, [$_SESSION['UserID']]);

            $result['tree_array'] = $tree_array;
            $result['seed_array'] = $seed_array;

            echo(json_encode($result));
            
        }
    }
// /growth/board/plant-tree/1/42/53
    function on_plant_tree($task_id, $position_x, $position_y) {
        if ($this->is_log_in()) {
            $sql = "
                UPDATE task SET PositionX = ? , PositionY = ? , DatePlant = now()
                WHERE UserID = ? AND TaskID = ?
            ";
            $this->db->update($sql, [$position_x, $position_y,$_SESSION['UserID'], $task_id]);
            redirect(full_url('board'));
        }
    }

    function on_place_seed($task_id, $position_x, $position_y) {
        if ($this->is_log_in()) {
            $sql = "
                UPDATE task SET PositionX = ? , PositionY = ?
                WHERE UserID = ? AND TaskID = ?
            ";
            $this->db->update($sql, [$position_x, $position_y,$_SESSION['UserID'], $task_id]);
            redirect(full_url('board'));
        }
    }
}
