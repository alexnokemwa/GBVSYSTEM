<?php

namespace app\core;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Database;

/**
 * Main Model trait
 */
trait Model
{
    use Database;

    public $limit = 10;
    public $offset = 0;
    public $order_type = "desc";
    public $order_column = "id";
    public $order_msgcolumn = "messageid";
    public $errors = [];

    public function findAll()
    {
        $order_column = $this->order_column;
        if ($order_column == 'id' && isset($this->primaryKey)) {
            $order_column = $this->primaryKey;
        }

        $query = "select * from $this->table order by $order_column $this->order_type limit $this->limit offset $this->offset";

        return $this->query($query);
    }

    public function where($data, $data_not = [])
    {
        $keys = array_keys($data);
        $keys_not = array_keys($data_not);
        $query = "select * from $this->table where ";

        foreach ($keys as $key) {
            $query .= $key . " = :" . $key . " && ";
        }

        foreach ($keys_not as $key) {
            $query .= $key . " != :" . $key . " && ";
        }

        $query = trim($query, " && ");

        $order_column = $this->order_column;
        if ($order_column == 'id' && isset($this->primaryKey)) {
            $order_column = $this->primaryKey;
        }

        $query .= " order by $order_column $this->order_type limit $this->limit offset $this->offset";
        $data = array_merge($data, $data_not);

        return $this->query($query, $data);
    }

    public function first($data, $data_not = [])
    {
        $keys = array_keys($data);
        $keys_not = array_keys($data_not);
        $query = "select * from $this->table where ";

        foreach ($keys as $key) {
            $query .= $key . " = :" . $key . " && ";
        }

        foreach ($keys_not as $key) {
            $query .= $key . " != :" . $key . " && ";
        }

        $query = trim($query, " && ");

        $query .= " limit $this->limit offset $this->offset";
        $data = array_merge($data, $data_not);

        $result = $this->query($query, $data);
        if ($result) {
            return $result[0];
        }

        return false;
    }

    public function insert($data)
    {

        /** remove unwanted data **/
        if (!empty($this->allowedColumns)) {
            foreach ($data as $key => $value) {

                if (!in_array($key, $this->allowedColumns)) {
                    unset($data[$key]);
                }
            }
        }

        $keys = array_keys($data);

        $query = "insert into $this->table (" . implode(",", $keys) . ") values (:" . implode(",:", $keys) . ")";
        $result = $this->query($query, $data);

        return $result;
    }

    public function update($id, $data, $id_column = 'id')
    {

        /** remove unwanted data **/
        if (!empty($this->allowedColumns)) {
            foreach ($data as $key => $value) {

                if (!in_array($key, $this->allowedColumns)) {
                    unset($data[$key]);
                }
            }
        }

        $keys = array_keys($data);
        $query = "update $this->table set ";

        foreach ($keys as $key) {
            $query .= $key . " = :" . $key . ", ";
        }

        $query = trim($query, ", ");

        $query .= " where $id_column = :$id_column ";

        $data[$id_column] = $id;

        $this->query($query, $data);
        return false;

    }

    public function updatemsg($id, $data, $id_column = 'messageid')
    {

        /** remove unwanted data **/
        if (!empty($this->allowedColumns)) {
            foreach ($data as $key => $value) {

                if (!in_array($key, $this->allowedColumns)) {
                    unset($data[$key]);
                }
            }
        }

        $keys = array_keys($data);
        $query = "update $this->table set ";

        foreach ($keys as $key) {
            $query .= $key . " = :" . $key . ", ";
        }

        $query = trim($query, ", ");

        $query .= " where $id_column = :$id_column ";

        $data[$id_column] = $id;

        $this->query($query, $data);
        return false;

    }

    public function delete($id, $id_column = 'id')
    {

        $data[$id_column] = $id;
        $query = "delete from $this->table where $id_column = :$id_column ";
        $this->query($query, $data);

        return false;

    }

    public function getError($key)
    {
        if (!empty($this->errors[$key])) {
            return $this->errors[$key];
        }

        return "";
    }

    protected function getPrimaryKey()
    {

        return $this->primaryKey ?? 'id';
    }

    public function validate($data)
    {

        $this->errors = [];

        if (!empty($this->validationRules)) {
            foreach ($this->validationRules as $column => $rules) {

                if (!isset($data[$column])) {
                    continue;
                }

                foreach ($rules as $rule) {

                    switch ($rule) {
                        case 'required':

                            if (empty($data[$column])) {
                                $this->errors[$column] = ucfirst($column) . " is required";
                            }
                            break;
                        case 'requiredterms':

                            if (empty($data[$column])) {
                                $this->errors[$column] = ucfirst($column) . " Please accept the terms and conditions";
                            }
                            break;
                        case 'email':

                            if (!filter_var(trim($data[$column]), FILTER_VALIDATE_EMAIL)) {
                                $this->errors[$column] = "Invalid email address";
                            }
                            break;
                        case 'alpha':

                            if (!preg_match("/^[a-zA-Z]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only have aphabetical letters without spaces";
                            }
                            break;
                        case 'alpha_space':

                            if (!preg_match("/^[a-zA-Z ]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only have aphabetical letters & spaces";
                            }
                            break;
                        case 'alpha_numeric':

                            if (!preg_match("/^[a-zA-Z0-9]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only have aphabetical letters & spaces";
                            }
                            break;
                        case 'alpha_numeric_symbol':

                            if (!preg_match("/^[a-zA-Z0-9\-\_\$\%\*\[\]\(\)\& ]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only have aphabetical letters & spaces";
                            }
                            break;
                        case 'alpha_numeric_symbol_space':
                            if (!preg_match("/^[a-zA-Z0-9\-\_\$\%\*\[\]\(\)\& ]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only contain alphabets, numbers, spaces, and symbols";
                            }
                            break;
                        case 'alpha_symbol':

                            if (!preg_match("/^[a-zA-Z\-\_\$\%\*\[\]\(\)\& ]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only have aphabetical letters & spaces";
                            }
                            break;

                        case 'not_less_than_8_chars':

                            if (strlen(trim($data[$column])) < 8) {
                                $this->errors[$column] = ucfirst($column) . " should not be less than 8 characters";
                            }
                            break;
                        case 'passwordmatch':
                            if ($data['password'] !== $data['confirm_password']) {
                                $this->errors[$column] = "Passwords do not match";
                            }
                            break;
                        case 'numeric':

                            if (!preg_match("/^[0-9]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only contain numeric digits without spaces";
                            }
                            break;
                        case 'numericphone':
                            if (!preg_match("/^\+[0-9]{1,12}$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should start with a '+' followed by up to 12 numeric digits without spaces, making a total of 13 characters.";
                            }
                            break;
                        case 'phone':
                            if (!preg_match("/^[0-9\+\-\(\)\s]+$/", trim($data[$column]))) {
                                $this->errors[$column] = ucfirst($column) . " should only contain numbers, +, -, (, ), and spaces";
                            }
                            break;
                        case 'unique':

                            $key = $this->getPrimaryKey();
                            if (!empty($data[$key])) {
                                //edit mode
                                if ($this->first([$column => $data[$column]], [$key => $data[$key]])) {
                                    $this->errors[$column] = ucfirst($column) . " should be unique";
                                }
                            } else {
                                //insert mode
                                if ($this->first([$column => $data[$column]])) {
                                    $this->errors[$column] = ucfirst($column) . " should be unique";
                                }
                            }
                            break;

                        default:
                            $this->errors['rules'] = "The rule " . $rule . " was not found!";
                            break;
                    }
                }
            }
        }

        if (empty($this->errors)) {
            return true;
        }

        return false;
    }


}
