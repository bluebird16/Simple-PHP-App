<?php

header("Content-Type: application/json");

require 'config.php';
require 'Database.php';
require 'User.php';

$config = require 'config.php';
$db = new Database($config);
$user = new User($db);

$method = $_SERVER['REQUEST_METHOD'];
$path = $_GET['action'] ?? '';
$data = json_decode(file_get_contents("php://input"), true);

switch ($path) {

    case 'register':
        if ($method !== 'POST') break;
        $user->register($data['name'], $data['email'], $data['password']);
        //echo json_encode(["message" => "Registered"]);
        //echo json_encode($user);
        exit;

    case 'login':
        if ($method !== 'POST') break;
        $token = $user->login($data['email'], $data['password']);
        if (!$token) {
            http_response_code(401);
            echo json_encode(["error" => "Invalid credentials"]);
            exit;
        }
        echo json_encode(["token" => $token]);
        exit;

    case 'profile':
        $auth = getallheaders()['Authorization'] ?? '';
        $token = str_replace("Bearer ", "", $auth);
        $profile = $user->profile($token);
        if (!$profile) {
            http_response_code(401);
            echo json_encode(["error" => "Unauthorized"]);
            exit;
        }
        echo json_encode($profile);
        exit;
}

http_response_code(404);
echo json_encode(["error" => "Endpoint not found"]);
