<?php
// Utility functions for the library management system

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Function to redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Function to redirect to admin dashboard if not admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ../member/dashboard.php');
        exit();
    }
}

// Function to sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Function to get user by ID
function getUserById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to get book by ID
function getBookById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT books.*, categories.name as category_name FROM books JOIN categories ON books.category_id = categories.id WHERE books.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to get all categories
function getAllCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get all books
function getAllBooks($pdo) {
    $stmt = $pdo->query("SELECT books.*, categories.name as category_name FROM books JOIN categories ON books.category_id = categories.id ORDER BY title");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get user's issued books
function getUserIssuedBooks($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT issues.*, books.title, books.author FROM issues JOIN books ON issues.book_id = books.id WHERE issues.user_id = ? ORDER BY issues.issue_date DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get all issue requests
function getAllIssueRequests($pdo) {
    $stmt = $pdo->query("SELECT issues.*, users.username, books.title FROM issues JOIN users ON issues.user_id = users.id JOIN books ON issues.book_id = books.id ORDER BY issues.created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get user's fine status
function getUserFineStatus($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT fine_status FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['fine_status'] : 'paid';
}

// Function to calculate fine for overdue books
function calculateFine($dueDate, $returnDate) {
    if (strtotime($returnDate) <= strtotime($dueDate)) {
        return 0;
    }
    $daysLate = ceil((strtotime($returnDate) - strtotime($dueDate)) / (60 * 60 * 24));
    return $daysLate * 10; // ₹10 per day
}

// Function to get pending fines count
function getPendingFinesCount($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member' AND fine_status = 'unpaid'");
    return $stmt->fetchColumn();
}
?>
