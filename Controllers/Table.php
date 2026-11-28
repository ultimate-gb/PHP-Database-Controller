<?php
require_once('Controllers/Database/MySqlController.php');
require_once('Controllers/Database/PdoController.php');
class Table
{
    /**
     * @var String $table Name of the table
     */
    private String $table = "";
    /**
     * @var DatabaseController $manager The controller with teh connection to database.
     */
    private DatabaseController $manager;

    /**
     * Build the table object with the table name and the manager.
     */
    public function __construct(String $name, DatabaseController  $manager) {
        $this->manager = $manager;
        $this->table = $name;
    }
    /**
     * @throws Exception When the operation can't works
     * @param $data Array with the key => value array. The key is the table column. The value is the value of the row you want to insert.
     */
    public function insert($data) {
        return $this->manager->insertIntoTable($this->table,$data);
    }

    /**
     * @throws Exception When the operation can't works
     * @param $data Array with the key => value array. The key is the table column. The value is the value of the row you want to update.
     * @param $where Array with the key => value array. The key is the table column. The value is the value of the row you want to search for an update
     */
    public function update($where, $data) {
        return $this->manager->updateData($this->table,$where,$data);
    }

    /**
     * @param $idList An idlist where you want to update.
     * @param $data Array with the key => value array. The key is the table column. The value is the value of the row you want to update.
     * @return int The number of updated elements
     */
    public function updateMultiple($idList, $data): int
    {
        return  $this->manager->updateMultipleData($this->table,$idList,$data);
    }

    /**
     * @throws Exception When the operation can't works
     * @param $id The id of row in the table
     */
    public function get($id) {
        return $this->manager->getData($this->table,$id);
    }

    /**
     * @throws Exception When the operation can't works
     * @param $data Array with the key => value array. The key is the table column. The value is the value of the row you want to search.
     */
    public function get_where($data): array
    {
        return $this->manager->getData_where($this->table,$data);
    }

    /**
     * @throws Exception When the operation can't works
     * Get all the rows of the table
     */
    public function getAll(): array
    {
        return $this->manager->getAllData($this->table);
    }

    /**
     * @throws Exception When the operation can't works
     * @param $id The id of the element you want to delete
     */
    public function delete($id): int
    {
        return $this->manager->deleteDataFromId($this->table, $id);
    }

    /**
     * @throws Exception When the operation can't works
     * @param $data Array with the key => value array. The key is the table column. The value is the value of the row you want to search for delete.
     */
    public function delete_where($data): int
    {
        return $this->manager->deleteData_where($this->table,$data);
    }
    /**
     * @throws Exception When the operation can't works
     * @param $idList Array A list of ids you want to delete
     */
    public function deleteMultiple($idList): int
    {
        return $this->manager->deleteMultipleData($this->table,$idList);
    }
}