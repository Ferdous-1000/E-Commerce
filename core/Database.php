<?php
/*
 * Custom PDO Database Wrapper Class
 * Connects to database, prepares statements, binds values, returns results securely
 */
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;

    private $dbHandler;
    private $statement;
    private $error;

    public function __construct() {
        // Set Database Source Name connection string
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname;
        
        $options = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ // Returns SQL records as clean PHP objects
        ];

        // Establish connection
        try {
            $this->dbHandler = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            die("Critical Database Connection Error: " . $this->error);
        }
    }

    // Prepare SQL statements
    public function query($sql) {
        $this->statement = $this->dbHandler->prepare($sql);
    }

    // Securely bind parametric values to SQL statements to stop injection threats
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->statement->bindValue($param, $value, $type);
    }

    // Execute the statement
    public function execute() {
        return $this->statement->execute();
    }

    // Fetch multiple rows (e.g., product catalog list arrays)
    public function resultSet() {
        $this->execute();
        return $this->statement->fetchAll();
    }

    // Fetch a singular row record (e.g., getting one user or unique item details)
    public function single() {
        $this->execute();
        return $this->statement->fetch();
    }

    // Count rows (crucial for evaluating pagination)
    public function rowCount() {
        return $this->statement->rowCount();
    }
}