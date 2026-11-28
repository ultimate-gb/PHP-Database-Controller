<?php
require_once('Libraries/ControllerType.php');
require_once('Controllers/Table.php');

/**
 * Database manager. This class manages and controls the connection to an SQL database.
 * It supports MySQL and PDO drivers.
 */
final class DBManager {
    /**
     * @var array $tables Contains the names of all database tables configured in databaseConfig.php.
     */
    public array $tables = array();

    /**
     * @var string $controllerType Indicates which database driver the DBManager uses.
     */
    private string $controllerType;

    /**
     * @param string $controllerType The database driver to use.
     */
    public function __construct(string $controllerType) {
        $this->setControllerType($controllerType);
    }

    /**
     * Establishes the database connection using the configuration defined in databaseConfig.php.
     *
     * @param string $controllerType The database driver to use.
     * @return void
     */
    public function setControllerType(string $controllerType): void {
        $config = require_once "Config/databaseConfig.php";
        $databaseInfo = $config['database'];
        try {
            $manager = null;
            switch ($controllerType) {
                case 'mysql':
                    $manager = new MySqlController($databaseInfo['host'],$databaseInfo['user'], $databaseInfo['password'],$databaseInfo['database']);
                    break;
                case 'pdo' :
                    $manager = new PdoController($databaseInfo['host'],$databaseInfo['user'], $databaseInfo['password'],$databaseInfo['database']);
                    break;
                default:
                    throw new Exception("Tipus invalid");
            }
            foreach ($config['tables'] as $table) {
                $this->tables[$table] = new Table($table, $manager);
            }
            $this->controllerType = $controllerType;
        } catch (Exception $e) {
            print $e->getMessage();
        }
    }

    /**
     * Returns the database driver currently used by the DBManager.
     *
     * @return string The controller type used by the object.
     */
    public function getControllerType(): string {
        return $this->controllerType;
    }
}


?>