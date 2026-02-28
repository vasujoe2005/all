<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];
    $table_id = $_POST['table_id'];

    try {
        // Begin transaction
        $pdo->beginTransaction();

        // Insert customer
        $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $phone]);
        $customer_id = $pdo->lastInsertId();

        // Insert reservation
        $stmt = $pdo->prepare("
            INSERT INTO reservations (customer_id, table_id, reservation_date, 
                                    reservation_time, guests, status)
            VALUES (?, ?, ?, ?, ?, 'confirmed')
        ");
        $stmt->execute([$customer_id, $table_id, $date, $time, $guests]);

        // Update table status
        $stmt = $pdo->prepare("UPDATE tables SET status = 'reserved' WHERE id = ?");
        $stmt->execute([$table_id]);

        // Commit transaction
        $pdo->commit();

        $_SESSION['message'] = 'Reservation created successfully!';
        $_SESSION['message_type'] = 'success';
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        $_SESSION['message'] = 'Error creating reservation: ' . $e->getMessage();
        $_SESSION['message_type'] = 'danger';
    }

    header('Location: index.php');
    exit();
}
