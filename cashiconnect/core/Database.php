<?php

class Database
{
    private static ?mysqli $instance = null;

    public static function getConnection(): mysqli
    {
        if (self::$instance === null) {
            $conn = mysqli_connect("localhost", "root", "", "cc");
            if (!$conn) {
                error_log("ChasiConnect DB connection failed: " . mysqli_connect_error());
                die("Database connection failed. Please try again later.");
            }
            mysqli_set_charset($conn, "utf8mb4");
            self::$instance = $conn;
        }
        return self::$instance;
    }

    private function __construct() {}
    private function __clone() {}
}
