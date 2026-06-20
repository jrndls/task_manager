<?php
class Database
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "task_manager";
    public $conn;
    public function __construct()
    {
        // Create connection
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        // Check connection
        if ($this->conn->connect_error) {
            //$message = "Connection failed: " . $this->conn->connect_error;
            //return $message;
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
    public function testing()
    {
        $message =  "Connection successful!";
        return $message;
    }
    public function __destruct()
    {
        $this->conn->close();
    }
}
