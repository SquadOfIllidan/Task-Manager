<?php

namespace App\models;


namespace App\Models;

use App\Config\Database;
use PDO;

class Task
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Создание задачи
     */
    public function create($data)
    {
        $sql = "INSERT INTO tasks (title, description, due_date, create_date, priority, category, status) 
                VALUES (:title, :description, :due_date, :create_date, :priority, :category, :status)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'] ?? null,
            ':due_date' => $data['due_date'],
            ':create_date' => $data['create_date'] ?? date('Y-m-d H:i:s'),
            ':priority' => $data['priority'] ?? 'средний',
            ':category' => $data['category'] ?? 'Личное',
            ':status' => $data['status'] ?? 0
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Получение всех задач с поиском и сортировкой
     */
    public function getAll($search = null, $sort = null)
    {
        $sql = "SELECT * FROM tasks WHERE 1=1";
        $params = [];

        // Поиск по названию
        if ($search) {
            $sql .= " AND title LIKE :search";
            $params[':search'] = "%$search%";
        }

        // Сортировка
        if ($sort === 'due_date') {
            $sql .= " ORDER BY due_date ASC";
        } elseif ($sort === 'created_at') {
            $sql .= " ORDER BY create_date ASC";
        } else {
            $sql .= " ORDER BY id DESC";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Получение задачи по ID
     */
    public function getById($id)
    {
        $sql = "SELECT * FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Обновление задачи
     */
    public function update($id, $data)
    {
        $sql = "UPDATE tasks SET ";
        $updates = [];
        $params = [':id' => $id];

        if (isset($data['title'])) {
            $updates[] = "title = :title";
            $params[':title'] = $data['title'];
        }
        if (isset($data['description'])) {
            $updates[] = "description = :description";
            $params[':description'] = $data['description'];
        }
        if (isset($data['due_date'])) {
            $updates[] = "due_date = :due_date";
            $params[':due_date'] = $data['due_date'];
        }
        if (isset($data['priority'])) {
            $updates[] = "priority = :priority";
            $params[':priority'] = $data['priority'];
        }
        if (isset($data['category'])) {
            $updates[] = "category = :category";
            $params[':category'] = $data['category'];
        }
        if (isset($data['status'])) {
            $updates[] = "status = :status";
            $params[':status'] = $data['status'];
        }

        if (empty($updates)) {
            return false;
        }

        $sql .= implode(', ', $updates) . " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Удаление задачи
     */
    public function delete($id)
    {
        $sql = "DELETE FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}