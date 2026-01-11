<?php

class User {
    private Database $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function register($name, $email, $pass) {
        try {
            $this->db->run(
                "INSERT INTO users (name,email,password,api_token)
                 VALUES (?,?,?,?)",
                [$name, $email, password_hash($pass, PASSWORD_BCRYPT), bin2hex(random_bytes(32))]
            );
            echo json_encode(["message" => "Successfully Registered"]);
        } catch (PDOException $e) {
            // 23000 = integrity constraint violation (duplicate entry)
            if ($e->getCode() === "23000") {
                http_response_code(409); // Conflict
                echo json_encode([
                    "message" => "Registration Failed",
                    "error" => "Email already exists"
                ]);
                exit;
            }

            http_response_code(500);
            echo json_encode([
                "message" => "Registration Failed",
                "error" => "Database error"
            ]);
        }

    }

    public function login($email, $pass) {
        $u = $this->db->run(
            "SELECT * FROM users WHERE email=?",
            [$email]
        )->fetch(PDO::FETCH_ASSOC);

        return ($u && password_verify($pass, $u['password'])) ? $u['api_token'] : false;
    }

    public function profile($token) {
        return $this->db->run(
            "SELECT id,name,email FROM users WHERE api_token=?",
            [$token]
        )->fetch(PDO::FETCH_ASSOC);
    }
}
