<?php
include 'includes/db_connect.php';

$queries = [
    "CREATE TABLE IF NOT EXISTS feedback_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        faculty_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        start_date DATETIME NOT NULL,
        end_date DATETIME NOT NULL,
        is_active BOOLEAN DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS session_questions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id INT NOT NULL,
        question_text TEXT NOT NULL,
        question_type ENUM('text','rating') NOT NULL DEFAULT 'text',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (session_id) REFERENCES feedback_sessions(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS session_responses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id INT NOT NULL,
        student_id INT NULL, -- Can be anonymous if null, but usually tracked to prevent dups
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (session_id) REFERENCES feedback_sessions(id) ON DELETE CASCADE
    )",
    "CREATE TABLE IF NOT EXISTS question_answers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        response_id INT NOT NULL,
        question_id INT NOT NULL,
        answer_text TEXT,
        rating_value INT,
        FOREIGN KEY (response_id) REFERENCES session_responses(id) ON DELETE CASCADE,
        FOREIGN KEY (question_id) REFERENCES session_questions(id) ON DELETE CASCADE
    )"
];

foreach ($queries as $sql) {
    if (!$conn->query($sql)) {
        echo "Error creating table: " . $conn->error . "<br>";
    } else {
        echo "Table created/checked successfully.<br>";
    }
}
?>
