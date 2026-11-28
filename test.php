<?php
include_once('Controllers/DBManager.php');

$db = new DBManager(ControllerType::$Pdo);

// GetAll Examples
$userList = $db->tables['tipuscotxe']->getAll();
var_dump($userList);

// Insert Examples
$db->tables['tipuscotxe']->insert(array('nom' => 'Electric'));
$db->tables['tipuscotxe']->insert(array('nom' => 'Hibrid'));
$db->tables['tipuscotxe']->insert(array('nom' => 'Pila de Hidrogen'));
$db->tables['tipuscotxe']->insert(array('nom' => 'Gasolina'));
$db->tables['tipuscotxe']->insert(array('nom' => 'Diesel'));

// Get with conditions examples
$result = $db->tables['tipuscotxe']->get_where(array('nom' => 'Electric'));
var_dump($result);

// Update Examples
$db->tables['tipuscotxe']->update(array('nom' => 'Electric'), array('nom' => 'Elèctric'));

// GetAll Examples
$userList = $db->tables['tipuscotxe']->getAll();
var_dump($userList);

// Delete Examples
$prova = array();

foreach($userList as $u) {
    array_push($prova, $u['id']);
}

try {
    $db->tables['tipuscotxe']->deleteMultiple($prova);
} catch (Exception $ex) {
    echo $ex->getMessage();
}

// Check if the records were deleted
$userList = $db->tables['tipuscotxe']->getAll();
var_dump($userList);
?>
