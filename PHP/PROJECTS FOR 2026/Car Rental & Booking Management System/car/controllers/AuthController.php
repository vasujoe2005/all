<?php
class AuthController {
    private $conn;

    public function __construct() {
        require_once 'config/database.php';
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->processLogin();
        } else {
            include 'views/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->processRegister();
        } else {
            include 'views/register.php';
        }
    }

    private function processLogin() {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Please fill in all fields';
            header('Location: index.php?page=login');
            exit;
        }

        $query = "SELECT id, name, email, password, role, status FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $user['password'])) {
                if ($user['status'] == 'blocked') {
                    $_SESSION['error'] = 'Your account has been blocked. Please contact administrator.';
                    header('Location: index.php?page=login');
                    exit;
                }

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] == 'admin') {
                    header('Location: index.php?page=admin');
                } else {
                    header('Location: index.php?page=dashboard');
                }
                exit;
            } else {
                $_SESSION['error'] = 'Invalid email or password';
            }
        } else {
            $_SESSION['error'] = 'Invalid email or password';
        }

        header('Location: index.php?page=login');
        exit;
    }

    private function processRegister() {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $license_number = trim($_POST['license_number']);
        $address = trim($_POST['address']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Validation
        if (empty($name) || empty($email) || empty($phone) || empty($license_number) || empty($address) || empty($password)) {
            $_SESSION['error'] = 'Please fill in all fields';
            header('Location: index.php?page=register');
            exit;
        }

        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Passwords do not match';
            header('Location: index.php?page=register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Password must be at least 6 characters long';
            header('Location: index.php?page=register');
            exit;
        }

        // Check if email already exists
        $query = "SELECT id FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = 'Email already exists';
            header('Location: index.php?page=register');
            exit;
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $query = "INSERT INTO users (name, email, password, phone, address, license_number, role) VALUES (:name, :email, :password, :phone, :address, :license_number, 'customer')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':license_number', $license_number);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            header('Location: index.php?page=login');
        } else {
            $_SESSION['error'] = 'Registration failed. Please try again.';
            header('Location: index.php?page=register');
        }
        exit;
    }
}
?>
