<?php
class Database {
    protected $mysqli;
    protected $statement = null;

    public function __construct($host, $db_username, $db_password, $db_name) {
        $this->mysqli = new mysqli($host, $db_username, $db_password, $db_name);
        if ($this->mysqli->connect_error) {
            trace('DB connect error');
        }
    }

    public function __destruct() {
        if (!$this->is_connect_error()) {
            $this->mysqli->close();
        }
        if ($this->statement) {
            $this->statement->close();
        }
    }

    public function is_connect_error() {
        return $this->mysqli->connect_error;
    }

    public function execute($sql, $var_array = []) {
        if ($this->is_connect_error()) {
            return false;
        }

        $this->statement = $this->mysqli->prepare($sql);

        if ($this->mysqli->error) {
            trace("Error while preparing statemant: {$this->mysqli->errno} - {$this->mysqli->error}: {$sql}");
            return false;
        }

        if (count($var_array) > 0) {
            $types = str_pad('', count($var_array), 's');
            $this->statement->bind_param($types, ...$var_array);
        }

        $this->statement->execute();

        if ($this->statement->error) {
            $vars = implode(', ', $var_array);
            trace("Error while execute statement: {$this->statement->errno}: {$sql} with var ({$vars})");
            return false;
        }

        return true;

    }

    public function select($sql, $var_array = []) {
        if ($this->execute($sql, $var_array) === false) {
            return false;
        }
        // return $this->statement->get_result();
        $result = $this->statement->get_result();
        $row_array = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_object()) {
                $row_array[] = $row;
            }
        }
        return $row_array;
    }

    public function select_first_row($sql, $var_array = []) {
        $row_array = $this->select($sql, $var_array);
        if (empty($row_array)) {
            return null;
        }
        return $row_array[0];
    }

    public function select_column_in_first_row($sql, $column, $var_array = []) {
        $row = $this->select_first_row($sql, $var_array);
        if (empty($row)) {
            // return $row;
            return null;
        }
        return $row->$column;
    }

    public function insert($sql, $var_array = []) {
        if ($this->execute($sql, $var_array) === false) {
            return false;
        }
        return $this->statement->insert_id;
    } 

    public function update($sql, $var_array = []) {
        if ($this->execute($sql, $var_array) === false) {
            return false;
        }
        return $this->statement->affected_rows;
    }  

    public function delete($sql, $var_array = []) {
        return $this->update($sql, $var_array);
    }
}
?>