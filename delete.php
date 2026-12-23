<?php
require "db.php";

// Only accepts form submissions, not someone just visiting the URL
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// this file was missing the header the other files send
// it tells the browser the reply is JSON, not a web page
header('Content-Type: application/json');

// Validates if the id is a whole number above 0
$class_id = filter_var($_POST['class_id'] ?? '', FILTER_VALIDATE_INT);

if ($class_id === false || $class_id < 1) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'errors' => ['class_id' => 'Class id must be a whole number above 0.']]);
    exit;
}

// Deletes it and handles errors
try {
    $stmt = $pdo->prepare("DELETE FROM classes WHERE class_id = ?");
    $stmt->execute([$class_id]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['general' => 'Something went wrong deleting the class.']]);
    exit;
}

// Checks the row was actually deleted
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'errors' => ['class_id' => 'No class with that id exists.']]);
    exit;
}

echo json_encode(["ok" => true]);
exit;