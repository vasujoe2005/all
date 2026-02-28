<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isAdmin()) {
    redirect('../index.php'); // Redirect to login if not admin (unified login handles both)
}

// Handle Form Submission
// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_election'])) {
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];

        try {
            $stmt = $pdo->prepare("INSERT INTO elections (title, description, start_time, end_time) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $start_time, $end_time]);
            setFlash("Election created successfully.");
            redirect("elections.php");
        } catch (PDOException $e) {
            setFlash("Error: " . $e->getMessage(), "error");
        }
    }

    if (isset($_POST['update_election'])) {
        $id = $_POST['election_id'];
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];

        try {
            $stmt = $pdo->prepare("UPDATE elections SET title = ?, description = ?, start_time = ?, end_time = ? WHERE id = ?");
            $stmt->execute([$title, $description, $start_time, $end_time, $id]);
            setFlash("Election updated successfully.");
            redirect("elections.php");
        } catch (PDOException $e) {
            setFlash("Error: " . $e->getMessage(), "error");
        }
    }
    
    if (isset($_POST['add_candidate'])) {
        $name = sanitize($_POST['name']);
        $party = sanitize($_POST['party']);
        $election_id = $_POST['election_id'];
        $photo = $_POST['photo'] ?: 'https://via.placeholder.com/150'; // fast fallback
        $manifesto = sanitize($_POST['manifesto']);

        try {
            $stmt = $pdo->prepare("INSERT INTO candidates (name, party, election_id, photo, manifesto) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $party, $election_id, $photo, $manifesto]);
            setFlash("Candidate added successfully.");
        } catch (PDOException $e) {
            setFlash("Error: " . $e->getMessage(), "error");
        }
    }
}

// Fetch Elections
$elections = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC")->fetchAll();

// Check for Edit Mode
$edit_election = null;
if (isset($_GET['edit'])) {
    $e_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ?");
    $stmt->execute([$e_id]);
    $edit_election = $stmt->fetch();
}

require '../includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <h1 style="margin-bottom: 30px;">Election Management</h1>

    <!-- Create/Edit Election Form -->
    <div class="glass-card" style="margin-bottom: 40px; border-left: 4px solid var(--primary-color);">
        <h2 style="margin-bottom: 20px;"><?php echo $edit_election ? 'Edit Election Schedule' : 'Schedule New Election'; ?></h2>
        <form action="" method="POST">
            <?php if ($edit_election): ?>
                <input type="hidden" name="election_id" value="<?php echo $edit_election['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Election Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. MLA General Election 2025" value="<?php echo $edit_election ? htmlspecialchars($edit_election['title']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" placeholder="Brief details about this election..."><?php echo $edit_election ? htmlspecialchars($edit_election['description']) : ''; ?></textarea>
            </div>
            <div class="grid-2" style="gap: 20px;">
                <div class="form-group">
                    <label>Start Time</label>
                    <input type="datetime-local" name="start_time" class="form-control" value="<?php echo $edit_election ? date('Y-m-d\TH:i', strtotime($edit_election['start_time'])) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>End Time</label>
                    <input type="datetime-local" name="end_time" class="form-control" value="<?php echo $edit_election ? date('Y-m-d\TH:i', strtotime($edit_election['end_time'])) : ''; ?>" required>
                </div>
            </div>
            
            <?php if ($edit_election): ?>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" name="update_election" class="btn btn-primary">Update Schedule</button>
                    <a href="elections.php" class="btn btn-outline">Cancel</a>
                </div>
            <?php else: ?>
                <button type="submit" name="create_election" class="btn btn-primary">Create Schedule</button>
            <?php endif; ?>
        </form>
    </div>

    <!-- Existing Elections List -->
    <h2 style="margin-bottom: 20px;">Existing Elections</h2>
    <div class="glass-card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <th style="padding: 15px;">ID</th>
                    <th style="padding: 15px;">Election Title</th>
                    <th style="padding: 15px;">Status</th>
                    <th style="padding: 15px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($elections as $election): 
                    $now = time();
                    $start = strtotime($election['start_time']);
                    $end = strtotime($election['end_time']);
                    $status = ($now < $start) ? 'Upcoming' : (($now > $end) ? 'Closed' : 'Active');
                    $color = ($status == 'Active') ? 'var(--success)' : (($status == 'Closed') ? 'var(--danger)' : 'var(--accent-color)');
                    
                    // Count candidates
                    $c_count = $pdo->query("SELECT COUNT(*) FROM candidates WHERE election_id = " . $election['id'])->fetchColumn();
                ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 15px;">#<?php echo $election['id']; ?></td>
                    <td style="padding: 15px;">
                        <strong><?php echo htmlspecialchars($election['title']); ?></strong><br>
                        <span style="font-size: 0.85rem; color: var(--text-muted);">
                            <?php echo date('M d, H:i', $start); ?> - <?php echo date('M d, H:i', $end); ?>
                        </span>
                    </td>
                    <td style="padding: 15px;">
                        <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo $status; ?></span>
                    </td>
                    <td style="padding: 15px; text-align: right;">
                        <a href="?edit=<?php echo $election['id']; ?>" class="btn btn-outline" style="font-size: 0.9rem; margin-right: 5px;">
                            Edit
                        </a>
                        <a href="manage_candidates.php?election_id=<?php echo $election['id']; ?>" class="btn btn-outline" style="font-size: 0.9rem;">
                            Manage Candidates (<?php echo $c_count; ?>)
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
