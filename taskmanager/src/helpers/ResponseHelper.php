<?php

namespace App\helpers;


class ResponseHelper
{
    /**
     * Отправка JSON ответа
     */
    public static function json($data, $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Успешный ответ
     */
    public static function success($message, $data = null, $statusCode = 200)
    {
        $response = ['message' => $message];
        if ($data !== null) {
            $response['data'] = $data;
        }
        self::json($response, $statusCode);
    }

    /**
     * Ошибка
     */
    public static function error($message, $statusCode = 400)
    {
        self::json(['error' => $message], $statusCode);
    }

    /**
     * Валидация данных задачи
     */
    public static function validateTask($data)
    {
        $errors = [];

        if (empty($data['title'])) {
            $errors[] = "Название обязательно";
        } elseif (strlen($data['title']) > 255) {
            $errors[] = "Название не должно превышать 255 символов";
        }

        if (!empty($data['due_date']) && !strtotime($data['due_date'])) {
            $errors[] = "Некорректный формат даты выполнения";
        }

        if (!empty($data['priority']) && !in_array($data['priority'], ['низкий', 'средний', 'высокий'])) {
            $errors[] = "Приоритет должен быть: низкий, средний или высокий";
        }

        if (!empty($data['status']) && !in_array($data['status'], [0, 1, '0', '1'])) {
            $errors[] = "Статус должен быть 0 (не выполнена) или 1 (выполнена)";
        }

        return $errors;
    }
}