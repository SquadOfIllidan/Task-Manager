<?php

namespace App\controllers;


use App\models\Task;
use App\helpers\ResponseHelper;

class TaskController
{
    private $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    public function create()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $errors = ResponseHelper::validateTask($data);
        if (!empty($errors)) {
            ResponseHelper::error(implode(', ', $errors), 400);
            return;
        }

        $data['create_date'] = $data['create_date'] ?? date('Y-m-d H:i:s');
        $data['status'] = $data['status'] ?? 0;

        try {
            $id = $this->taskModel->create($data);
            ResponseHelper::success('Task created successfully', ['id' => $id], 201);
        } catch (\Exception $e) {
            ResponseHelper::error('Failed to create task: ' . $e->getMessage(), 500);
        }
    }

    public function getAll()
    {
        $search = $_GET['search'] ?? null;
        $sort = $_GET['sort'] ?? null;

        try {
            $tasks = $this->taskModel->getAll($search, $sort);

            foreach ($tasks as &$task) {
                $task['status_text'] = $task['status'] ? 'выполнена' : 'не выполнена';
            }

            ResponseHelper::json($tasks, 200);
        } catch (\Exception $e) {
            ResponseHelper::error('Failed to fetch tasks: ' . $e->getMessage(), 500);
        }
    }

    public function getById($id)
    {
        try {
            $task = $this->taskModel->getById($id);

            if (!$task) {
                ResponseHelper::error('Task not found', 404);
                return;
            }

            $task['status_text'] = $task['status'] ? 'выполнена' : 'не выполнена';

            ResponseHelper::json($task, 200);
        } catch (\Exception $e) {
            ResponseHelper::error('Failed to fetch task: ' . $e->getMessage(), 500);
        }
    }

    public function update($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $task = $this->taskModel->getById($id);
        if (!$task) {
            ResponseHelper::error('Task not found', 404);
            return;
        }

        if (isset($data['title']) && strlen($data['title']) > 255) {
            ResponseHelper::error('Название не должно превышать 255 символов', 400);
            return;
        }

        if (isset($data['priority']) && !in_array($data['priority'], ['низкий', 'средний', 'высокий'])) {
            ResponseHelper::error('Приоритет должен быть: низкий, средний или высокий', 400);
            return;
        }

        try {
            $this->taskModel->update($id, $data);
            ResponseHelper::success('Task updated successfully');
        } catch (\Exception $e) {
            ResponseHelper::error('Failed to update task: ' . $e->getMessage(), 500);
        }
    }

    public function delete($id)
    {
        $task = $this->taskModel->getById($id);
        if (!$task) {
            ResponseHelper::error('Task not found', 404);
            return;
        }

        try {
            $this->taskModel->delete($id);
            ResponseHelper::success('Task deleted successfully');
        } catch (\Exception $e) {
            ResponseHelper::error('Failed to delete task: ' . $e->getMessage(), 500);
        }
    }
}