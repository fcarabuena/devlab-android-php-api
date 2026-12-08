<?php
// JSON API para sa Android app
header('Content-Type: application/json');
require __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    if (empty($in['name']) || empty($in['course'])) {
        http_response_code(400);
        exit(json_encode(['error' => 'name at course ay required']));
    }
    $stmt = mysqli_prepare($conn, 'INSERT INTO students (name, course) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'ss', $in['name'], $in['course']);
    mysqli_stmt_execute($stmt);
    http_response_code(201);
    exit(json_encode(['id' => mysqli_insert_id($conn), 'name' => $in['name'], 'course' => $in['course']]));
}

$res = mysqli_query($conn, 'SELECT id, name, course FROM students ORDER BY id DESC');
echo json_encode(mysqli_fetch_all($res, MYSQLI_ASSOC));
