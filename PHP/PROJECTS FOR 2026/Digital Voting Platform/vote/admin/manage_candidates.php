<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$election_id = isset($_GET['election_id']) ? $_GET['election_id'] : null;

if (!$election_id) {
    setFlash("Invalid election ID.", "error");
    redirect('elections.php');
}

// Fetch Election Details
$stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ?");
$stmt->execute([$election_id]);
$election = $stmt->fetch();

if (!$election) {
    redirect('elections.php');
}

// Handle Add Candidate
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_candidate'])) {
        $name = sanitize($_POST['name']);
        $party = sanitize($_POST['party']);
        $photo = $_POST['photo'] ?: 'https://via.placeholder.com/150';
        $manifesto = sanitize($_POST['manifesto']);

        try {
            $stmt = $pdo->prepare("INSERT INTO candidates (name, party, election_id, photo, manifesto) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $party, $election_id, $photo, $manifesto]);
            setFlash("Candidate added successfully.");
        } catch (PDOException $e) {
            setFlash("Error: " . $e->getMessage(), "error");
        }
    }

    if (isset($_POST['delete_candidate'])) {
        $candidate_id = $_POST['candidate_id'];
        $pdo->prepare("DELETE FROM candidates WHERE id = ?")->execute([$candidate_id]);
        setFlash("Candidate removed.");
    }
}

// Fetch Candidates for this election
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE election_id = ? ORDER BY id DESC");
$stmt->execute([$election_id]);
$candidates = $stmt->fetchAll();

require '../includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div style="margin-bottom: 30px;">
        <a href="elections.php" class="btn btn-outline" style="margin-bottom: 10px;">&larr; Back to Elections</a>
        <h1>Manage Candidates</h1>
        <p style="color: var(--accent-color); font-size: 1.2rem;">For: <?php echo htmlspecialchars($election['title']); ?></p>
    </div>

    <div class="grid-2">
        <!-- Add Candidate Form -->
        <div class="glass-card">
            <h2 style="margin-bottom: 20px;">Add New Candidate</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Candidate Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Party / Affiliation</label>
                    <input type="text" name="party" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Photo URL</label>
                    <input type="text" name="photo" class="form-control" placeholder="https://example.com/photo.jpg">
                </div>
                <div class="form-group">
                    <label>Manifesto / Slogan</label>
                    <textarea name="manifesto" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" name="add_candidate" class="btn btn-primary" style="width: 100%;">Add to Ballot</button>
            </form>
        </div>

        <!-- List Candidates -->
        <div class="glass-card">
            <h2 style="margin-bottom: 20px;">Current Candidates (<?php echo count($candidates); ?>)</h2>
            
            <?php if (empty($candidates)): ?>
                <p style="color: var(--text-muted);">No candidates added yet.</p>
            <?php else: ?>
                <div style="max-height: 500px; overflow-y: auto; padding-right: 10px;">
                    <?php foreach ($candidates as $candidate): ?>
                        <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                            <img src="<?php echo $candidate['photo']; ?>" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                            <div style="flex: 1;">
                                <h4 style="margin: 0;"><?php echo htmlspecialchars($candidate['name']); ?></h4>
                                <small style="color: var(--text-muted);"><?php echo htmlspecialchars($candidate['party']); ?></small>
                            </div>
                            <form action="" method="POST" onsubmit="return confirm('Remove this candidate?');">
                                <input type="hidden" name="candidate_id" value="<?php echo $candidate['id']; ?>">
                                <button type="submit" name="delete_candidate" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem; border-color: var(--danger); color: var(--danger);">Remove</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
