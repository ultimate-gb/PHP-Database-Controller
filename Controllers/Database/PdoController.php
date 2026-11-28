<?php

include_once('Controllers/Database/Generic/DatabaseController.php');

final class PdoController extends DatabaseController {

    /**
     * @param string $hostname - The database host IP or hostname.
     * @param string $user - The database username.
     * @param string $password - The database user's password.
     * @param string $database - The name of the database you want to connect to.
     */
    public function __construct(string $hostname, string $user, string $password, string $database)
    {
        try {
            $dsn = 'mysql:dbname='. $database.';host='.$hostname;
            $this->controller = new PDO($dsn, $user, $password);
        } catch (PDOException $e) {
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
        echo $sql;
        $stmt = $this->controller->prepare($sql);
        if($stmt == false) {
            throw new Exception("Ha ocurregut un error");
        }
        for($i = 0; $i < count($values); $i++) {
            $stmt->bindValue($i+1, $values[$i], PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->rowCount();
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param int $id - The ID of the row you want to retrieve.
     * @return array The row data.
     */
    public function getData(string $table, int $id): array {
        $result= array();
        try {
            $sql = 'SELECT * FROM '. $table . ' WHERE id=:id';
            $stmt = $this->controller->prepare($sql, array(PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY));
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $result = $row;
            }
        } catch (Exception $ex) {
            throw new Exception("Ha ocurregut un error");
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
        $sqlCount = "SELECT count(*) FROM " . $table ." WHERE ";
        $i = 0;
        $values = array();
        foreach($data as $key=>$value) {
            $sql.=$key . " like ?";
            $sqlCount.=$key . " like ?";
            array_push($values,$value);
            if($i < (count($data)-1)) {
                $sql.= " and ";
                $sqlCount.= " and ";
            }
            $i++;
        }
        $result = array();
        try {
            $stmt = $this->controller->prepare($sql);
            $res=$this->controller->prepare($sqlCount);
            for($i = 0; $i < count($values); $i++) {
                $stmt->bindValue($i+1, $values[$i], PDO::PARAM_STR);
                $res->bindValue($i+1, $values[$i], PDO::PARAM_STR);
            }
            $stmt->execute();
            $res->execute();
            $queryNumRows = $res->fetchColumn();
            if($queryNumRows > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    array_push($result, $row);
                }
            }
        } catch(PDOException $ex) {
            throw new Exception("Ha ocurregut un error");
        }
        return $result;
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @return array An array containing all rows from the table.
     */
    public function getAllData(string $table): array {
        $result = array();
        try {
            $sql = 'SELECT * FROM ' . $table;
            $stmt = $this->controller->prepare($sql, array(PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY));
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                array_push($result, $row);
            }
        } catch (Exception $ex) {
            throw new Exception("Ha ocurregut un error");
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
        try {
            $stmt = $this->controller->prepare($sql);
            $stmt->bindValue(1, $id, PDO::PARAM_INT);
            $stmt->execute();
        } catch(PDOException $ex) {
            throw new Exception("Ha ocurregut un error");
        }
        return $stmt->rowCount();
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $idList - An array containing the IDs of the rows you want to delete.
     * @return int The number of successfully deleted rows.
     * @throws Exception If the operation fails.
     */
    public function deleteMultipleData(string $table, array $idList): int {
        $this->controller->beginTransaction();
        $i = 0;
        foreach($idList as $id) {
            if($this->deleteDataFromId($table,$id) == 0) {
                $this->controller->rollBack();
                return 0;
            }
            else {
                $i++;
            }
        }
        if($i == count($idList)) {
            $this->controller->commit();
        }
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
        foreach($data as $key=>$value) {
            $sql.=$key . " like ?";
            array_push($values,$value);
            if($i < (count($data)-1)) {
                $sql.= " and ";
            }
            $i++;
        }
        try {
            $stmt = $this->controller->prepare($sql);
            for($i = 0; $i < count($values); $i++) {
                $stmt->bindValue($i+1, $values[$i], PDO::PARAM_STR);
            }
            $stmt->execute();
        } catch(PDOException $ex) {
            throw new Exception("Ha ocurregut un error");
        }
        return $stmt->rowCount();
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
        if($stmt == false) {
            throw new Exception("Ha ocurregut un error");
        }
        for($i = 0; $i < count($values); $i++) {
            $stmt->bindValue($i+1, $values[$i], PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->rowCount();
    }

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $idList - An array containing the IDs of the rows you want to update.
     * @param array $data - An associative array where each key represents a table column and each value represents the new value.
     * @return int The number of affected rows.
     * @throws Exception If the operation fails.
     */
    public function updateMultipleData(string $table, array $idList, array $data): int {
        $this->controller->beginTransaction();
        $i = 0;
        foreach($idList as $id) {
            if($this->updateData($table,array('id'=>$id), $data) == 0) {
                $this->controller->rollBack();
                return 0;
            }
            else {
                $i++;
            }
        }
        if($i == count($idList)) {
            $this->controller->commit();
        }
        return $i;
    }
}