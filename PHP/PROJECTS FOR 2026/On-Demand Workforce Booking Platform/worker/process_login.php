<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ? AND role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            switch ($role) {
                case 'admin':
                    header("Location: admin_dashboard.php");
                    break;
                case 'worker':
                    header("Location: worker_dashboard.php");
                    break;
                case 'client':
                    header("Location: client_dashboard.php");
                    break;
                default:
                    $_SESSION['error'] = "Invalid role.";
                    header("Location: login.php?role=$role");
            }
            exit();
        } else {
            $_SESSION['error'] = "Invalid password.";
        }
    } else {
        $_SESSION['error'] = "Invalid username or role.";
    }

    header("Location: login.php?role=$role");
    exit();
}

$conn->close();
?>
