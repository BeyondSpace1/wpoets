<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOStatement;

/**
 * Item Model
 * 
 * Handles database operations for service items.
 */
class Item
{
    private PDO $conn;
    private string $table_name = "items";

    public ?int $id = null;
    public ?int $category_id = null;
    public ?string $title = null;
    public ?string $description = null;
    public ?string $image_url = null;
    public int $display_order = 0;

    /**
     * @param PDO $db
     */
    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    /**
     * Read items by category ID
     * 
     * @param int $category_id
     * @return PDOStatement
     */
    public function readByCategoryId(int $category_id): PDOStatement
    {
        $query = "SELECT * FROM {$this->table_name} WHERE category_id = :category_id ORDER BY display_order ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['category_id' => $category_id]);

        return $stmt;
    }

    /**
     * Create a new item
     * 
     * @return bool
     */
    public function create(): bool
    {
        $query = "INSERT INTO {$this->table_name} 
                  SET category_id = :category_id, 
                      title = :title, 
                      description = :description, 
                      image_url = :image_url, 
                      display_order = :display_order";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':category_id' => $this->category_id,
            ':title'       => $this->title,
            ':description' => $this->description,
            ':image_url'   => $this->image_url,
            ':display_order' => $this->display_order,
        ]);
    }

    /**
     * Update an existing item
     * 
     * @return bool
     */
    public function update(): bool
    {
        $query = "UPDATE {$this->table_name} 
                  SET category_id = :category_id, 
                      title = :title, 
                      description = :description, 
                      image_url = :image_url, 
                      display_order = :display_order 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':category_id' => $this->category_id,
            ':title'       => $this->title,
            ':description' => $this->description,
            ':image_url'   => $this->image_url,
            ':display_order' => $this->display_order,
            ':id'          => $this->id,
        ]);
    }

    /**
     * Delete an item
     * 
     * @return bool
     */
    public function delete(): bool
    {
        $query = "DELETE FROM {$this->table_name} WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([':id' => $this->id]);
    }
}
