<?php
session_start();
include 'includes/db_connect.php';
include 'includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $role = sanitize($conn, $_POST['role']);
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];

    if ($action == 'register') {
        $full_name = sanitize($conn, $_POST['full_name']);
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            header("Location: login.php?role=$role&error=Passwords do not match");
            exit();
        }

        // Check if email exists
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            header("Location: login.php?role=$role&error=Email already exists");
            exit();
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, email, password, role) VALUES ('$full_name', '$email', '$hashed_password', '$role')";

        if ($conn->query($sql) === TRUE) {
            header("Location: login.php?role=$role&success=Account created successfully. Please login.");
        } else {
            header("Location: login.php?role=$role&error=Error creating account");
        }

    } elseif ($action == 'login') {
        $sql = "SELECT * FROM users WHERE email='$email' AND role='$role'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];

                if ($role == 'student') {
                    header("Location: student/dashboard.php");
                } elseif ($role == 'faculty') {
                    header("Location: faculty/dashboard.php");
                }
            } else {
                header("Location: login.php?role=$role&error=Invalid password");
            }
        } else {
            header("Location: login.php?role=$role&error=User not found or incorrect role");
        }
    }
}
?>
