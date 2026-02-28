 <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "political_portal_tvk";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Select database
if (!$conn->select_db($dbname)) {
    die("Database selection failed: " . $conn->error);
}
?>
