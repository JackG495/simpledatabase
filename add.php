<?php
require "db.php";

// Only accepts form submissions, not someone just visiting the URL
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// moved below the POST check, so the redirect above isn't sent labelled as JSON
header('Content-Type: application/json');

// settings in one place so the numbers can't drift apart
// $max_description should match the maxlength in index.php and the column size in the database
$max_description = 255;
// the most rows the table can hold, stops someone filling the database with junk
$max_rows = 100;

// reads one form field safely
// anyone can send data without using the form, e.g. class_code[]=x makes $_POST["class_code"] an ARRAY
// and trim() on an array crashes PHP, so anything that isn't a plain string is treated as empty
function post_string($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

$new_id = null;

// Retrieves the passed information (CHANGED: now goes through post_string, which also trims whitespace)
$class_code = post_string("class_code");
$class_name = post_string("class_name");
$class_description = post_string("class_description");
$year_completed = filter_var(post_string("year_completed"), FILTER_VALIDATE_INT);
$semester_completed = filter_var(post_string("semester_completed"), FILTER_VALIDATE_INT);

// Check each field and collect problems
$errors = [];

if (!preg_match('/^[A-Za-z0-9-]{1,20}$/', $class_code)) {
    $errors["class_code"] = 'Class code must be 1-20 letters, numbers or hyphens.';
}
if ($class_name === '' || mb_strlen($class_name) > 100) {
    $errors["class_name"] = 'Class name is required and must be 100 characters or fewer.';
}
// uses $max_description instead of a hardcoded 500
if (mb_strlen($class_description) > $max_description) {
    $errors["class_description"] = "Description must be $max_description characters or fewer.";
}
if ($year_completed === false || $year_completed < 1990 || $year_completed > (int) date('Y') + 1) {
    $errors["year_completed"] = 'Year must be a valid year.';
}
if (!in_array($semester_completed, [1, 2], true)) {
    $errors["semester_completed"] = 'Semester must be 1 or 2.';
}

// If there is errors there is no reason to try and add to the database, so it's skipped
if (!$errors) {
    try {
        // counts the rows already in the table and refuses to add more once the cap is reached
        // the "general" error has no box under it, so app.js shows it in the general error line
        $count = (int) $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();

        if ($count >= $max_rows) {
            $errors['general'] = 'The table is full. Delete a class or reset the demo first.';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO classes (class_code, class_name, class_description, year_completed, semester_completed)
                VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$class_code, $class_name, $class_description, $year_completed, $semester_completed]);
            $new_id = (int) $pdo->lastInsertId();
        }
    } catch (Throwable $e) {
        if ($e instanceof PDOException && ($e->errorInfo[1] ?? null) === 1062) {
            $errors['class_code'] = 'That class code already exists.';
        } else {
            error_log($e->getMessage());
            $errors['general'] = 'Something went wrong saving the class.';
        }
    }
}

// Reports any errors
if ($errors) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

echo json_encode([
    'ok' => true,
    'class' => [
        'class_id'           => $new_id,
        'class_code'         => $class_code,
        'class_name'         => $class_name,
        'class_description'  => $class_description,
        'year_completed'     => $year_completed,
        'semester_completed' => $semester_completed,
    ],
]);

exit;