<?php
session_start();
require_once 'includes/db_connect.php';

// Search logic
$search = $_GET['q'] ?? '';
$location = $_GET['l'] ?? '';
$type = $_GET['t'] ?? '';

$sql = "SELECT jobs.*, users.name as employer_name FROM jobs 
        LEFT JOIN users ON jobs.posted_by = users.id 
        WHERE status = 'open'";

if ($search) {
    $sql .= " AND (title LIKE '%$search%' OR description LIKE '%$search%')";
}
if ($location) {
    $sql .= " AND location LIKE '%$location%'";
}
if ($type) {
    $sql .= " AND type = '$type'";
}

$sql .= " ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<?php include 'includes/header.php'; ?>

<section class="section" style="padding-top: 3rem;">
    <div class="container">
        <!-- Search Bar -->
        <div class="glass-panel" style="padding: 1.5rem; margin-bottom: 3rem;">
            <form method="GET" action="" style="display: grid; grid-template-columns: 2fr 1.5fr 1fr auto; gap: 1rem; align-items: end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Keywords</label>
                    <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Job title or keyword">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Location</label>
                    <input type="text" name="l" value="<?php echo htmlspecialchars($location); ?>" class="form-control" placeholder="City or State">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Type</label>
                    <select name="t" class="form-control">
                        <option value="">Any</option>
                        <option value="Full-time" <?php if($type=='Full-time') echo 'selected'; ?>>Full-time</option>
                        <option value="Part-time" <?php if($type=='Part-time') echo 'selected'; ?>>Part-time</option>
                        <option value="Contract" <?php if($type=='Contract') echo 'selected'; ?>>Contract</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="height: 48px;">Search</button>
            </form>
        </div>

        <h2 style="margin-bottom: 2rem;">Available <span class="text-gradient">Positions</span></h2>

        <div class="card-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="job-card">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <span class="badge badge-purple"><?php echo htmlspecialchars($row['type']); ?></span>
                            <span style="font-size: 0.875rem; color: var(--text-muted);"><?php echo date('M d', strtotime($row['created_at'])); ?></span>
                        </div>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">
                            <a href="job_details.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </h3>
                        <p style="color: var(--text-muted); margin-bottom: 1rem;">
                            <i class="fa-solid fa-building"></i> <?php echo htmlspecialchars($row['employer_name'] ?? 'Company'); ?>
                        </p>
                        <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                            <i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($row['location']); ?>
                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; color: var(--text-main);"><?php echo str_replace('$', '₹', htmlspecialchars($row['salary'])); ?></span>
                            <a href="job_details.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; font-size: 1.25rem; color: var(--text-muted);">No jobs found matching your criteria.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
