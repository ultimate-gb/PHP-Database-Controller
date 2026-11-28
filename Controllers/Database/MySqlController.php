<?php

include_once('Controllers/Database/Generic/DatabaseController.php');

final class MySqlController extends DatabaseController {

    /**
     * @param string $hostname - The database host IP or hostname.
     * @param string $user - The database username.
     * @param string $password - The database user's password.
     * @param string $database - The name of the database you want to connect to.
     */
    public function __construct(string $hostname, string $user, string $password, string $database)
    {
        $this->controller = new mysqli($hostname, $user, $password, $database);
        if($this->controller == false) {
            throw new Exception("No s'ha connectat a la base de dades");
        }
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $data - An associative array where each key represents a table column and each value represents the data to insert.
     * @return int The number of affected rows.
     * @throws Exception If the operation fails.
     */
    public function insertIntoTable(string $table, array $data): int {
        $sql = "INSERT INTO " . $table . "(";
        $i = 0;
        $values = array();
        $paramType = "";
        foreach($data as $key=>$value) {
            $sql.=$key;
            $paramType.="s";
            array_push($values,$value);
            if($i < (count($data)-1)) {
                $sql.= ",";
            }
            $i++;
        }
        $sql.=") VALUES(";
        $i=0;
        foreach($data as $value) {
            $sql.='?';
            if($i < (count($data)-1)) {
                $sql.= ",";
            }
            $i++;
        }
        $sql.=")";
        $stmt = $this->controller->prepare($sql);
        if($stmt == false) {
            throw new Exception("Ha ocurregut un error");
        }
        $stmt->bind_param($paramType,...$values);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param int $id - The ID of the row you want to retrieve.
     * @return array The row data.
     */
    public function getData(string $table, int $id): array {
        $query = $this->controller->query('SELECT * FROM '. $table . ' WHERE id='.$id);
        $result= array();
        if ($row = $query->fetch_assoc()) {
            $result = $row;
        }
        return $result;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $data - An associative array where each key represents a table column and each value represents the value to search for.
     * @return array An array containing all matching rows.
     * @throws Exception If the operation fails.
     */
    public function getData_where(string $table, array $data): array {
        $sql = "SELECT * FROM " . $table ." WHERE ";
        $i = 0;
        $values = array();
        $paramType = "";
        foreach($data as $key=>$value) {
            $sql.= $key . "= ?";
            $paramType.="s";
            array_push($values,$value);
            if($i < (count($data)-1)) {
                $sql.= " and ";
            }
            $i++;
        }
        $stmt = $this->controller->prepare($sql);
        if($stmt == false) {
            throw new Exception("Ha ocurregut un error");
        }
        $stmt->bind_param($paramType,...$values);
        $stmt->execute();
        $result = array();
        $queryResult = $stmt->get_result();
        if($queryResult->num_rows > 0) {
            while ($row = $queryResult->fetch_assoc()) {
                array_push($result, $row);
            }
        }
        return $result;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @return array An array containing all rows from the table.
     */
    public function getAllData(string $table): array {
        $query = $this->controller->query('SELECT * FROM '. $table);
        $result = array();
        while ($row = $query->fetch_assoc()) {
            array_push($result, $row);
        }
        return $result;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param int $id - The ID of the row you want to delete.
     * @return int The number of affected rows.
     * @throws Exception If the operation fails.
     */
    public function deleteDataFromId(string $table, int $id): int {
        $sql = "DELETE FROM " . $table ." WHERE id=?";
        $stmt = $this->controller->prepare($sql);
        if($stmt == false) {
            throw new Exception("Ha ocurregut un error");
        }
        $stmt->bind_param('i',$id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $idList - An array containing the IDs of the rows you want to delete.
     * @return int The number of successfully deleted rows.
     * @throws Exception If the operation fails.
     */
    public function deleteMultipleData(string $table, array $idList): int {
        $this->controller->autocommit(false);
        $i = 0;
        foreach($idList as $id) {
            if($this->deleteDataFromId($table,$id) == 0) {
                $this->controller->rollback();
                return 0;
            }
            else {
                $i++;
            }
        }
        if($i == count($idList)) {
            $this->controller->commit();
        }
        $this->controller->autocommit(true);
        return $i;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $data - An associative array where each key represents a table column and each value represents the value to search for when deleting rows.
     * @return int The number of affected rows.
     * @throws Exception If the operation fails.
     */
    public function deleteData_where(string $table, array $data): int {
        $sql = "DELETE FROM " . $table ." WHERE ";
        $i = 0;
        $values = array();
        $paramType = "";
        foreach($data as $key=>$value) {
            $sql.=$key . " like ?";
            $paramType .= "s";
            array_push($values,$value);
            if($i < (count($data)-1)) {
                $sql.= " and ";
            }
            $i++;
        }
        $stmt = $this->controller->prepare($sql);
        if($stmt == false) {
            throw new Exception("Ha ocurregut un error");
        }
        $stmt->bind_param($paramType,...$values);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $where - An associative array containing the conditions used to identify the rows to update.
     * @param array $data - An associative array where each key represents a table column and each value represents the new value.
     * @return int The number of affected rows.
     * @throws Exception If the operation fails.
     */
    public function updateData(string $table, array $where, array $data): int {
        $sql = "UPDATE " . $table . " SET ";
        $i = 0;
        $values = array();
        $paramType = "";
        foreach($data as $key=>$value) {
            $sql.=$key . " = ?";
            $paramType.="s";
            array_push($values,$value);
            if($i < (count($data)-1)) {
                $sql.= ",";
            }
            $i++;
        }
        $sql .= " WHERE ";
        foreach($where as $key=>$value) {
            $sql.= $key . "= ?";
            $paramType.="s";
            array_push($values,$value);
            if($i < (count($where)-1)) {
                $sql.= " and ";
            }
            $i++;
        }
        $stmt = $this->controller->prepare($sql);
        var_dump($sql);
        if($stmt == false) {
            throw new Exception("Ha ocurregut un error");
        }
        $stmt->bind_param($paramType,...$values);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $idList - An array containing the IDs of the rows you want to update.
     * @param array $data - An associative array where each key represents a table column and each value represents the new value.
     * @return int The number of affected rows.
     * @throws Exception If the operation fails.
     */
    public function updateMultipleData(string $table, array $idList, array $data): int {
        $this->controller->autocommit(false);
        $i = 0;
        foreach($idList as $id) {
            if($this->updateData($table,array('id'=>$id), $data) == 0) {
                $this->controller->rollback();
                return 0;
            }
            else {
                $i++;
            }
        }
        if($i == count($idList)) {
            $this->controller->commit();
        }
        $this->controller->autocommit(true);
        return $i;
    }
}
?>