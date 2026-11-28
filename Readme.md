# PHP Database Controller

A simple PHP project to manage database operations using MySQLi or PDO.

## Features

- Connect to a MySQL database.
- Insert new records.
- Get data from tables.
- Update existing records.
- Delete records.
- Manage multiple records.
- Support for MySQLi and PDO controllers.

## Requirements

The project was developed and tested with:

- PHP 8.1.10
- Apache 2.4.54
- MySQL 8.0.30

## Database

The project includes a simple SQL file to create the database tables and test the project.

You can use this file with `test.php` to try the database operations.

## Configuration

Edit the `Config/databaseConfig.php` file to configure the database connection and select the tables you want to use.

## Usage

You can select the database controller when creating the DBManager object.

```php
$db = new DBManager(ControllerType::$Pdo);
```

The database tables can be accessed using the `tables` property.

```php
$db->tables['tipuscotxe']->insert(array('nom' => 'Electric'));
```

See `test.php` for more examples.