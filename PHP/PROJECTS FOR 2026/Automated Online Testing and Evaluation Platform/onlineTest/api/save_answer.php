<?php
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$user_id = $_SESSION['user_id'];
$exam_id = $input['exam_id'];
$q_id = $input['question_id']; // This is the question ID from DB
$option = isset($input['option']) ? $input['option'] : null;
$status = $input['status']; // answered, marked_for_review, etc.

try {
    // Check if response exists
    $stmt = $pdo->prepare("SELECT id FROM student_responses WHERE user_id=? AND exam_id=? AND question_id=?");
    $stmt->execute([$user_id, $exam_id, $q_id]);
    
    if ($stmt->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE student_responses SET selected_option=?, status=?, updated_at=NOW() WHERE user_id=? AND exam_id=? AND question_id=?");
        $update->execute([$option, $status, $user_id, $exam_id, $q_id]);
    } else {
        $insert = $pdo->prepare("INSERT INTO student_responses (user_id, exam_id, question_id, selected_option, status) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$user_id, $exam_id, $q_id, $option, $status]);
    }
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
