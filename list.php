<?php
require "db.php";
// Tells the browser the reply is JSON, not a web page
header('Content-Type: application/json');

try {
    // Fetches every row, in the same order as the page's own query
    $rows = $pdo->query(
        "SELECT class_id, class_code, class_name, class_description, year_completed, semester_completed
         FROM classes ORDER BY class_id ASC"
    )->fetchAll();

    // Replies with the rows, using the same names addRowToList already expects
    echo json_encode(['ok' => true, 'rows' => $rows]);
} catch (Throwable $e) {
    // Saves the real error to the log, but only shows the visitor a friendly message
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['general' => 'Could not load the classes.']]);
}