<?php
include 'config.php'; // Include your database connection file

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // Get the movie ID from the URL

    // Prepare the DELETE statement
    $query = "DELETE FROM movies WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);

    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        header('Location: admin_dashboard.php?message=Movie deleted successfully'); // Redirect with success message
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "No movie ID specified.";
}
?>