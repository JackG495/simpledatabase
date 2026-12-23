<?php
require "db.php";

// Only accepts form submissions, not someone just visiting the URL
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// From here on every reply is JSON
header('Content-Type: application/json');

// NEW: must match $max_description in add.php, the maxlength in index.php and the column size
$max_description = 255;

// reads one form field safely
// anyone can send data without using the form, e.g. class_code[]=x makes $_POST["class_code"] an ARRAY
// and trim() on an array crashes PHP, so anything that isn't a plain string is treated as empty
function post_string($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// Sends an error reply and stops, so we don't repeat these lines everywhere
function fail($errors, $status = 422) {
    http_response_code($status);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

// Validates the id (CHANGED: goes through post_string like the other fields)
$class_id = filter_var(post_string("class_id"), FILTER_VALIDATE_INT);
if ($class_id === false || $class_id < 1) {
    fail(['class_id' => 'Class id must be a whole number above 0.'], 400);
}

// Loads the current row, which also proves the class exists
try {
    $load = $pdo->prepare(
        "SELECT class_code, class_name, class_description, year_completed, semester_completed
         FROM classes WHERE class_id = ?"
    );
    $load->execute([$class_id]);
    $current = $load->fetch();
} catch (Throwable $e) {
    error_log($e->getMessage());
    fail(['general' => 'Something went wrong loading the class.'], 500);
}

if (!$current) {
    fail(['class_id' => 'No class with that id exists.'], 404);
}

// For each field: use what was typed, or keep the current value if left blank
// every field below now reads through post_string instead of trim($_POST[...])
$class_code = post_string("class_code");
if ($class_code === "") {
    $class_code = $current["class_code"];
}

$class_name = post_string("class_name");
if ($class_name === "") {
    $class_name = $current["class_name"];
}

$class_description = post_string("class_description");
if ($class_description === "") {
    $class_description = $current["class_description"] ?? "";
}

$year_raw = post_string("year_completed");
$year_completed = $year_raw === ""
    ? (int) $current["year_completed"]
    : filter_var($year_raw, FILTER_VALIDATE_INT);

$semester_raw = post_string("semester_completed");
$semester_completed = $semester_raw === ""
    ? (int) $current["semester_completed"]
    : filter_var($semester_raw, FILTER_VALIDATE_INT);

// Same rules as add.php, run on the final values
$errors = [];

if (!preg_match('/^[A-Za-z0-9-]{1,20}$/', $class_code)) {
    $errors['class_code'] = 'Class code must be 1-20 letters, numbers or hyphens.';
}
if ($class_name === '' || mb_strlen($class_name) > 100) {
    $errors['class_name'] = 'Class name is required and must be 100 characters or fewer.';
}
// CHANGED: uses $max_description instead of a hardcoded 500
if (mb_strlen($class_description) > $max_description) {
    $errors['class_description'] = "Description must be $max_description characters or fewer.";
}
if ($year_completed === false || $year_completed < 1990 || $year_completed > (int) date('Y') + 1) {
    $errors['year_completed'] = 'Year must be a valid year.';
}
if (!in_array($semester_completed, [1, 2], true)) {
    $errors['semester_completed'] = 'Semester must be 1 or 2.';
}

if ($errors) {
    fail($errors);
}

// Everything is valid, so update the row
try {
    $stmt = $pdo->prepare(
        "UPDATE classes
         SET class_code = ?, class_name = ?, class_description = ?,
             year_completed = ?, semester_completed = ?
         WHERE class_id = ?"
    );
    $stmt->execute([$class_code, $class_name, $class_description,
                    $year_completed, $semester_completed, $class_id]);
} catch (Throwable $e) {
    if ($e instanceof PDOException && ($e->errorInfo[1] ?? null) === 1062) {
        // 1062 means duplicate entry, so another class already has this code
        fail(['class_code' => 'That class code already exists.']);
    }
    error_log($e->getMessage());
    fail(['general' => 'Something went wrong updating the class.'], 500);
}

echo json_encode(['ok' => true]);