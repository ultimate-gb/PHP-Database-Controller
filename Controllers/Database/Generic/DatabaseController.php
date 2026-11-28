<?php
/**
 * Abstract class that defines the common methods for all database controllers.
 */
abstract class DatabaseController {
    protected $controller;

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $data - An associative array containing the columns and values to insert.
     * @return int The number of affected rows.
     */
    abstract protected function insertIntoTable(string $table, array $data): int;

    /**
     * @param string $table - The name of the table you want to use.
     * @param int $id - The ID of the row you want to retrieve.
     * @return array The row data.
     */
    abstract protected function getData(string $table, int $id): array;

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $data - An associative array containing the search conditions.
     * @return array An array containing all matching rows.
     */
    abstract protected function getData_where(string $table, array $data): array;

    /**
     * @param string $table - The name of the table you want to use.
     * @return array An array containing all rows from the table.
     */
    abstract protected function getAllData(string $table): array;

    /**
     * @param string $table - The name of the table you want to use.
     * @param int $id - The ID of the row you want to delete.
     * @return int The number of affected rows.
     */
    abstract protected function deleteDataFromId(string $table, int $id): int;

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $idList - An array containing the IDs of the rows you want to delete.
     * @return int The number of successfully deleted rows.
     */
    abstract protected function deleteMultipleData(string $table, array $idList): int;

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $data - An associative array containing the search conditions for deleting rows.
     * @return int The number of affected rows.
     */
    abstract protected function deleteData_where(string $table, array $data): int;

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $where - An associative array containing the conditions used to identify the rows to update.
     * @param array $data - An associative array containing the new column values.
     * @return int The number of affected rows.
     */
    abstract protected function updateData(string $table, array $where, array $data): int;

    /**
     * @param string $table - The name of the table you want to use.
     * @param array $idList - An array containing the IDs of the rows you want to update.
     * @param array $data - An associative array containing the new column values.
     * @return int The number of affected rows.
     */
    abstract protected function updateMultipleData(string $table, array $idList, array $data): int;
}
?>