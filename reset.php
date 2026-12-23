<?php
require "db.php";
// Tells the browser the reply is JSON, not a web page
header('Content-Type: application/json');

// Only accepts requests sent by the reset button, not someone just visiting the URL
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['general' => 'Invalid request.']]);
    exit;
}

// The original rows, in the same order as the columns in the INSERT below:
// code, name, description, year, semester
$seed = [
    // ---------- YEAR 1 ----------
    // keep your existing COSC2801 row as it is, since you already have the official text
    ['COSC2801', 'Java Programming Bootcamp', 'Intensive introduction to programming in Java, covering control structures, small practical applications, testing and debugging.', 2025, 1],
    ['COSC2803', 'Java Programming Studio', 'Project-based course where you apply Java to larger programs, building on the bootcamp.', 2025, 1],
    ['MATH2466', 'Introduction to Mathematics for Computing', 'Foundational maths concepts that prepare you for the maths used in computing.', 2025, 1],
    ['MATH2411', 'Mathematics for Computing 1', 'Core mathematics for computing, including discrete maths and logical reasoning.', 2025, 2],
    ['COSC2802', 'C++ Programming Bootcamp', 'Intensive introduction to programming in C++, including its core syntax and concepts.', 2025, 2],
    ['COSC2804', 'C++ Programming Studio', 'Project-based course where you apply C++ to larger programs, building on the bootcamp.', 2025, 2],

    // ---------- YEAR 2 ----------
    ['INTE2625', 'Introduction to Cyber Security', 'Overview of core security concepts, common threats and the ways systems are defended.', 2026, 1],
    ['COSC2758', 'Full Stack Development', 'Building complete web applications covering the front end, back end and database.', 2026, 1],
    ['ISYS1118', 'Software Engineering Fundamentals', 'Introduction to the software development life cycle and the practices used to build software.', 2026, 1],
    ['COSC2123', 'Algorithms and Analysis', 'Designing algorithms and data structures and analysing how efficient they are.', 2026, 1],
    ['COSC2274', 'Software Requirements Engineering', 'Gathering, analysing and documenting what a software system needs to do.', 2026, 2],
    ['COSC2299', 'Software Engineering: Process and Tools', 'Team-based development processes and the tools used to manage and deliver software.', 2026, 2],
    ['ISYS3459', 'Systems Architecture and Design', 'Designing the structure and components of larger software systems.', 2026, 2],
    ['ISYS1087', 'Software Testing', 'Techniques for testing software and assuring its quality.', 2026, 2],
];

try {
    // Deletes every row AND restarts the id counter at 1
    // (can't be undone and has no WHERE, so it always wipes the whole table)
    $pdo->exec("TRUNCATE TABLE classes");

    // Prepares the insert once, then reuses it for every seed row
    $stmt = $pdo->prepare(
        "INSERT INTO classes (class_code, class_name, class_description, year_completed, semester_completed)
         VALUES (?, ?, ?, ?, ?)"
    );
    // Each inner list has five items for the five ?s, so it goes straight into execute
    foreach ($seed as $row) {
        $stmt->execute($row);
    }

    // Fetches the fresh rows so the page can redraw the table without asking again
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
    echo json_encode(['ok' => false, 'errors' => ['general' => 'Could not reset the table.']]);
}