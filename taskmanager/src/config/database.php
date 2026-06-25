<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $connection;

    private $dbConfig = [
        'host' => 'localhost',
        'dbname' => 'task_manager',
        'user' => 'root',
        'password' => '',
        'port' => '3306'
    ];

    private function __construct()
    {
        try {
            $this->connection = new PDO(
                "mysql:host={$this->dbConfig['host']};port={$this->dbConfig['port']};dbname={$this->dbConfig['dbname']};charset=utf8mb4",
                $this->dbConfig['user'],
                $this->dbConfig['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }

    public function setConfig($host, $dbname, $user, $password, $port = '3306')
    {
        $this->dbConfig = [
            'host' => $host,
            'dbname' => $dbname,
            'user' => $user,
            'password' => $password,
            'port' => $port
        ];
    }
}