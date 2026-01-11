<?php

class Database {
    private PDO $db;

    public function __construct($c) {
        $this->db = new PDO(
            "mysql:host={$c['host']};dbname={$c['db']};charset=utf8mb4",
            $c['user'],
            $c['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public function run($sql, $args = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);
        return $stmt;
    }
}
