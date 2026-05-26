<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOStatement;

/**
 * Category Model
 */
class Category
{
    private PDO $conn;
    private string $table_name = "categories";

    public int $id;
    public string $name;
    public string $created_at;

    /**
     * @param PDO $db
     */
    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    /**
     * Read all categories
     * 
     * @return PDOStatement
     */
    public function readAll(): PDOStatement
    {
        $query = "SELECT id, name, created_at FROM {$this->table_name} ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }
}
