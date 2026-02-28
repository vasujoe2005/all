x<?php include 'header.php'; ?>
<div class="container mt-5">
    <h2 class="mb-4 text-center fancy-heading">Now Showing</h2>
    <div class="row justify-content-center">
        <?php 
        // Query to fetch only movies currently on air, limited to 6 entries
        $query = "SELECT * FROM movies WHERE status = 'on_air' LIMIT 6";
        $result = mysqli_query($conn, $query);
        
        // Check if any movies are returned
        if (mysqli_num_rows($result) > 0):
            while($movie = mysqli_fetch_assoc($result)): 
        ?>
            <div class="col-md-4 mb-4">
                <div class="movie-poster">
                    <img src="<?php echo htmlspecialchars($movie['image']); ?>" 
                         class="img-fluid rounded shadow" 
                         alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                         style="aspect-ratio: 2/3; object-fit: cover;">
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
