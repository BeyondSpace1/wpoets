<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Database Connection Manager
 * 
 * Handles PDO connection setup and management.
 */
class Database
{
    private string $host = "localhost";
    private string $db_name = "wpoets_test";
    private string $username = "admin";
    private string $password = "NewPassword123";
    private ?PDO $conn = null;

    /**
     * Get established PDO database connection
     * 
     * @return PDO
     * @throws RuntimeException if connection fails
     */
    public function getConnection(): PDO
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            // Log the error in production. For now, we throw a generic exception to avoid leaking details.
            throw new RuntimeException("Database connection failed. Please check your configuration.");
        }

        return $this->conn;
    }
}
