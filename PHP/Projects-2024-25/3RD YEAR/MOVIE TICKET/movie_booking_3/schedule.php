<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$movie_id = $_GET['movie_id'];
$query = "SELECT * FROM movies WHERE id = $movie_id";
$result = mysqli_query($conn, $query);
$movie = mysqli_fetch_assoc($result);

$shifts = ['8:00 AM', '12:00 PM', '6:00 PM', '10:00 PM'];
?>
<div class="container mt-5">
    <h2 class="mb-4">Select Show Time</h2>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><?php echo $movie['title']; ?></h5>
            <p class="card-text"><?php echo $movie['description']; ?></p>
        </div>
    </div>
    <div class="row">
        <?php foreach($shifts as $shift): ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $shift; ?></h5>
                        <a href="seats.php?movie_id=<?php echo $movie_id; ?>&shift=<?php echo urlencode($shift); ?>" 
                           class="btn btn-primary">Select Seats</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'footer.php'; ?>