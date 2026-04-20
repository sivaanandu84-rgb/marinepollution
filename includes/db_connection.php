<?php
/**
 * Database Connection File
 * marine-pollution-website/includes/db_connection.php
 */

// Prevent direct access
if (!defined('DB_HOST')) {
    // Database configuration
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'marine_pollution_db');
}

/**
 * Database Connection Class
 * Handles all database operations
 */
class Database {
    private $host;
    private $user;
    private $pass;
    private $dbname;
    private $conn;
    private $connected = false;

    /**
     * Constructor - Initialize database connection parameters
     */
    public function __construct($host = DB_HOST, $user = DB_USER, $pass = DB_PASS, $dbname = DB_NAME) {
        $this->host = $host;
        $this->user = $user;
        $this->pass = $pass;
        $this->dbname = $dbname;
    }

    /**
     * Connect to database
     * @return mysqli|false Connection object or false on failure
     */
    public function connect() {
        try {
            // Create connection
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            
            // Check connection
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            // Set charset to UTF-8
            $this->conn->set_charset("utf8mb4");
            
            // Set connection as successful
            $this->connected = true;
            
            return $this->conn;
            
        } catch (Exception $e) {
            // Log error (in production, use error_log instead of echo)
            error_log("Database Connection Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get the connection object
     * @return mysqli|null
     */
    public function getConnection() {
        if (!$this->connected) {
            $this->connect();
        }
        return $this->conn;
    }

    /**
     * Close database connection
     */
    public function closeConnection() {
        if ($this->connected && $this->conn) {
            $this->conn->close();
            $this->connected = false;
        }
    }

    /**
     * Check if connected
     * @return bool
     */
    public function isConnected() {
        return $this->connected;
    }

    /**
     * Execute query with prepared statement
     * @param string $sql SQL query with placeholders
     * @param string $types Parameter types (s, i, d, b)
     * @param array $params Parameters to bind
     * @return mysqli_stmt|false Statement object or false
     */
    public function executeQuery($sql, $types = "", $params = []) {
        if (!$this->connected) {
            $this->connect();
        }
        
        try {
            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }
            
            if (!empty($params) && !empty($types)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            return $stmt;
            
        } catch (Exception $e) {
            error_log("Query Execution Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get last inserted ID
     * @return int
     */
    public function lastInsertId() {
        return $this->conn->insert_id;
    }

    /**
     * Escape string for safe query
     * @param string $string
     * @return string
     */
    public function escapeString($string) {
        if (!$this->connected) {
            $this->connect();
        }
        return $this->conn->real_escape_string($string);
    }

    /**
     * Begin transaction
     */
    public function beginTransaction() {
        if (!$this->connected) {
            $this->connect();
        }
        $this->conn->begin_transaction();
    }

    /**
     * Commit transaction
     */
    public function commit() {
        if ($this->connected) {
            $this->conn->commit();
        }
    }

    /**
     * Rollback transaction
     */
    public function rollback() {
        if ($this->connected) {
            $this->conn->rollback();
        }
    }
}

/**
 * Simple function to get database connection (for backward compatibility)
 * @return mysqli|false
 */
function getDbConnection() {
    $db = new Database();
    return $db->connect();
}

/**
 * Initialize global connection variable
 */
$database = new Database();
$conn = $database->connect();

// Check connection and create tables if not exists
if ($conn) {
    // Optional: Create tables automatically if they don't exist
    $create_tables = false; // Set to true if you want auto-create tables
    
    if ($create_tables) {
        $tables_sql = "
            CREATE TABLE IF NOT EXISTS pollution_stats (
                id INT AUTO_INCREMENT PRIMARY KEY,
                stat_name VARCHAR(100) NOT NULL,
                stat_value INT NOT NULL,
                stat_unit VARCHAR(50)
            );
            
            CREATE TABLE IF NOT EXISTS pollution_facts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                fact_text TEXT NOT NULL,
                fact_source VARCHAR(255),
                is_active INT DEFAULT 1
            );
            
            CREATE TABLE IF NOT EXISTS pledges (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                pledge_text TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
            
            CREATE TABLE IF NOT EXISTS subscribers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(100) NOT NULL UNIQUE,
                subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
            
            CREATE TABLE IF NOT EXISTS contacts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                message TEXT NOT NULL,
                submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
            
            CREATE TABLE IF NOT EXISTS cleanup_events (
                id INT AUTO_INCREMENT PRIMARY KEY,
                event_name VARCHAR(200) NOT NULL,
                event_date DATE NOT NULL,
                location VARCHAR(255),
                description TEXT,
                max_volunteers INT DEFAULT 50
            );
        ";
        
        // Execute multiple queries
        if ($conn->multi_query($tables_sql)) {
            do {
                // Consume all results
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            } while ($conn->more_results() && $conn->next_result());
        }
    }
}
?>