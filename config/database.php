<?php

class Database {
    private $host     = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "ngepng";
    private $connection;

    // Constructor to establish the database connection
    public function __construct() {
        $this->connection = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Check connection
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }

        //echo "Connected successfully"; // Just for testing, you can remove this line
    }


    public function real_escape_string($string) {
    // todo: make sure your connection is active etc.
        return $this->connection->real_escape_string($string);
    }
    public function getLastInsertedId() {
        // Retrieve and return the last inserted ID
        return $this->connection->insert_id;
    }

    // Method to perform database queries
    public function query($sql) {
        return $this->connection->query($sql);
    }
    
    // Method to perform database queries
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }

    // Method to close the database connection
    public function close() {
        $this->connection->close();
    }
}