<?php
session_start(); // Start the session
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate that required fields are not empty
    if (empty($_POST['movie_id']) || empty($_POST['shift']) || empty($_POST['selected_seats']) ||
        empty($_POST['name']) || empty($_POST['email']) || empty($_POST['phone']) || empty($_POST['date'])) {
        die("All fields are required");
    }

    $movie_id = (int)$_POST['movie_id'];
    $shift = mysqli_real_escape_string($conn, $_POST['shift']);
    $selected_seats = $_POST['selected_seats'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $date = mysqli_real_escape_string($conn, $_POST['date']); // Get the date

    // Generate unique booking ID
    $booking_id = uniqid('BOOK_', true);
    
    // Validate that seats string is not empty
    if (empty($selected_seats)) {
        die("No seats selected");
    }
    
    // Split seats string into array
    $seats = explode(',', $selected_seats);
    $total_price = 0;
    
    try {
        // Start transaction
        mysqli_begin_transaction($conn);
        
        foreach($seats as $seat) {
            // Validate seat format
            if (!empty($seat) && strlen($seat) >= 2) {
                $row = strtoupper($seat[0]);  // First character is row
                $price = ($row <= 'E') ? 350 : 200;  // Set price based on row
                $total_price += $price;
                
                // Check if seat is already booked
                $check_query = "SELECT id FROM bookings WHERE movie_id = ? AND shift = ? AND seat_number = ? AND booking_date = ?";
                $stmt = mysqli_prepare($conn, $check_query);
                mysqli_stmt_bind_param($stmt, "isss", $movie_id, $shift, $seat, $date);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) > 0) {
                    throw new Exception("Seat $seat is already booked!");
                }
                
                // Insert booking
                $insert_query = "INSERT INTO bookings (name, email, phone, movie_id, shift, seat_number, price, booking_id, booking_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $insert_query);
                mysqli_stmt_bind_param($stmt, "sssissdss", $name, $email, $phone, $movie_id, $shift, $seat, $price, $booking_id, $date);
                
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Error booking seat $seat");
                }
            }
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Redirect to confirmation page
        header("Location: booking_confirmation.php?booking_id=" . urlencode($booking_id));
        exit();
        
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        $_SESSION['error_message'] = $e->getMessage(); // Set error message in session
        header("Location: movie_display.php"); // Redirect back to the movie display page
        exit();
    }
}
?>