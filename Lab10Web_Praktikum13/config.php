<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database {
    public mysqli $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_lab13");
        $this->conn->set_charset("utf8mb4");
    }
}

$db = new Database();
