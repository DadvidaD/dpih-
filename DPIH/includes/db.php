<?php
// Modern OOP Database Connection Management

class Database {
    private $host = 'localhost';
    private $user = 'root';
    private $pass = ''; // Use a strong password in production!
    private $dbname = 'dpih_db';
    public $conn;

    public function __construct() {
        // Professional error reporting setup: throw exceptions on errors
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            if ($this->conn->connect_error) {
                // Connection failed: Log error and stop gracefully
                error_log("Database connection failed: " . $this->conn->connect_error);
                throw new Exception("Database connection failed.");
            }
        } catch (Exception $e) {
            // Display generic error message to the user, hide internal details
            die("Service Unavailable: Cannot connect to the system database.");
        }
    }
    
    // Returns the mysqli connection object for use in other files
    public function getConnection() {
        return $this->conn;
    }
}

// Instantiate the database connection once
$database = new Database();
$conn = $database->getConnection();
?>

