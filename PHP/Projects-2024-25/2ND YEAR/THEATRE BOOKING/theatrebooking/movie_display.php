<?php
include 'header.php';

if (isset($_SESSION['error_message'])) {
    echo "<script>alert('" . addslashes($_SESSION['error_message']) . "');</script>";
    unset($_SESSION['error_message']); // Clear the message after displaying it
}

$query = "SELECT * FROM movies WHERE status = 'on_air'";
$result = mysqli_query($conn, $query);
?>
<div class="container mt-5">
    <h2 class="mb-4 text-center fancy-heading">Movies On Air</h2>
    <div class="row">
        <?php while($movie = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 mb-4">
                <div class="card movie-card h-100">
                    <!-- Movie Poster -->
                    <img src="<?php echo htmlspecialchars($movie['image']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                         style="height: 400px; object-fit: cover;">
                    
                    <!-- Movie Details -->
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($movie['description']); ?></p>
                        <p class="card-text"><small class="text-muted">Duration: <?php echo htmlspecialchars($movie['duration']); ?> mins</small></p>
                        
                        <!-- Booking Button -->
                        <div class="mt-auto">
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <a href="schedule.php?movie_id=<?php echo $movie['id']; ?>" class="btn btn-primary w-100">Book Now</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-secondary w-100">Login to Book</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include 'footer.php'; ?>
