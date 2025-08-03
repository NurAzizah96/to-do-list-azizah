<?php

// Ini adalah contoh sederhana API PHP.
// Untuk aplikasi Laravel yang sebenarnya, Anda akan menggunakan Routes dan Controllers.

header('Content-Type: application/json');

// Koneksi ke database (contoh sederhana, sesuaikan dengan konfigurasi Laravel Anda)
// Dalam lingkungan Laravel, Anda akan menggunakan Eloquent Models.
$servername = "localhost";
$username = "root"; // Sesuaikan dengan username database Anda
$password = "";     // Sesuaikan dengan password database Anda
$dbname = "laravel"; // Sesuaikan dengan nama database Anda

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(["error" => "Koneksi database gagal: " . $e->getMessage()]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$request_uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$resource = $request_uri[count($request_uri) - 1]; // Mengambil bagian terakhir dari URI

// Logika API
switch ($method) {
    case 'GET':
        if ($resource === 'tasks') {
            $stmt = $conn->prepare("SELECT * FROM tasks");
            $stmt->execute();
            $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($tasks);
        } elseif (is_numeric($resource) && $request_uri[count($request_uri) - 2] === 'tasks') {
            $id = (int)$resource;
            $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $task = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($task) {
                echo json_encode($task);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Tugas tidak ditemukan."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Permintaan tidak valid."]);
        }
        break;

    case 'POST':
        if ($resource === 'tasks') {
            $data = json_decode(file_get_contents("php://input"), true);
            if (isset($data['title']) && isset($data['description'])) {
                $title = $data['title'];
                $description = $data['description'];
                $is_completed = isset($data['is_completed']) ? (int)$data['is_completed'] : 0;
                $priority = isset($data['priority']) ? $data['priority'] : 'medium';

                $stmt = $conn->prepare("INSERT INTO tasks (title, description, is_completed, priority, created_at, updated_at) VALUES (:title, :description, :is_completed, :priority, NOW(), NOW())");
                $stmt->bindParam(':title', $title);
                $stmt->bindParam(':description', $description);
                $stmt->bindParam(':is_completed', $is_completed);
                $stmt->bindParam(':priority', $priority);
                $stmt->execute();
                http_response_code(201);
                echo json_encode(["message" => "Tugas berhasil ditambahkan.", "id" => $conn->lastInsertId()]);
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Data tidak lengkap."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Permintaan tidak valid."]);
        }
        break;

    case 'PUT':
        if (is_numeric($resource) && $request_uri[count($request_uri) - 2] === 'tasks') {
            $id = (int)$resource;
            $data = json_decode(file_get_contents("php://input"), true);
            if (isset($data['title']) && isset($data['description'])) {
                $title = $data['title'];
                $description = $data['description'];
                $is_completed = isset($data['is_completed']) ? (int)$data['is_completed'] : null;
                $priority = isset($data['priority']) ? $data['priority'] : null;

                $sql = "UPDATE tasks SET title = :title, description = :description, updated_at = NOW()";
                if ($is_completed !== null) {
                    $sql .= ", is_completed = :is_completed";
                }
                if ($priority !== null) {
                    $sql .= ", priority = :priority";
                }
                $sql .= " WHERE id = :id";

                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':title', $title);
                $stmt->bindParam(':description', $description);
                if ($is_completed !== null) {
                    $stmt->bindParam(':is_completed', $is_completed);
                }
                if ($priority !== null) {
                    $stmt->bindParam(':priority', $priority);
                }
                $stmt->bindParam(':id', $id);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    echo json_encode(["message" => "Tugas berhasil diperbarui."]);
                } else {
                    http_response_code(404);
                    echo json_encode(["message" => "Tugas tidak ditemukan atau tidak ada perubahan."]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["message" => "Data tidak lengkap."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Permintaan tidak valid."]);
        }
        break;

    case 'DELETE':
        if (is_numeric($resource) && $request_uri[count($request_uri) - 2] === 'tasks') {
            $id = (int)$resource;
            $stmt = $conn->prepare("DELETE FROM tasks WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                echo json_encode(["message" => "Tugas berhasil dihapus."]);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Tugas tidak ditemukan."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Permintaan tidak valid."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Metode tidak diizinkan."]);
        break;
}

$conn = null; // Tutup koneksi database

?>
