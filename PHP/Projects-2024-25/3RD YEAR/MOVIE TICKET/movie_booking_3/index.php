<?php include 'header.php'; ?>
<div class="container mt-5">
    <h2 class="mb-4 text-center fancy-heading">Now Showing</h2>
    <div class="row justify-content-center">
        <?php 
        // Query to fetch all movies currently on air
        $query = "SELECT * FROM movies WHERE status = 'on_air'";
        $result = mysqli_query($conn, $query);
        
        // Check if any movies are returned
        if (mysqli_num_rows($result) > 0):
            while($movie = mysqli_fetch_assoc($result)): 
        ?>
            <div class="col-md-4 mb-4">
                <div class="movie-poster" style="position: relative; width: 100%; padding-top: 150%; overflow: hidden;">
                    <img src="<?php echo htmlspecialchars($movie['image']); ?>" 
                         class="img-fluid rounded shadow" 
                         alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                    <h5 class="text-center mt-2"><?php echo htmlspecialchars($movie['title']); ?></h5>
                </div>
            </div>
        <?php 
            endwhile;
        else: 
        ?>
            <p class="text-center">No movies are currently showing.</p>
        <?php endif; ?>
    </div>
</div>
<?php include 'footer.php'; ?>