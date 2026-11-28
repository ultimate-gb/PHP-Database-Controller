<?php

/**
 * Defines the supported database controller types.
 */
abstract class ControllerType
{
    /**
     * @var string MySQL controller type.
     */
    public static $MySql = "mysql";

    /**
     * @var string PDO controller type.
     */
    public static $Pdo = "pdo";
}

?>