<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$election_id = isset($_GET['election_id']) ? $_GET['election_id'] : null;

if (!$election_id) {
    redirect('dashboard.php');
}

// Fetch Election Details
$stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ?");
$stmt->execute([$election_id]);
$election = $stmt->fetch();

if (!$election) {
    die("Election not found");
}

// Check verification logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gov_id = sanitize($_POST['gov_id']);
    
    // Verify against DB
    $stmt = $pdo->prepare("SELECT * FROM voters WHERE id = ? AND gov_id = ?");
    $stmt->execute([$user_id, $gov_id]);
    $verified = $stmt->fetch();

    if ($verified) {
        // Set a specific session flag for this election
        $_SESSION['verified_election_' . $election_id] = true;
        redirect("ballot.php?election_id=$election_id");
    } else {
        setFlash("Government ID verification failed. Please try again.", "error");
    }
}

require '../includes/header.php';
?>

<div class="container" style="padding: 80px 0;">
    <div class="glass-card" style="max-width: 500px; margin: 0 auto; text-align: center;">
        <h2 style="margin-bottom: 20px;">Identity Verification</h2>
        <p style="margin-bottom: 10px; color: var(--text-muted);">
            To proceed with <strong><?php echo htmlspecialchars($election['title']); ?></strong>, 
            you must re-verify your identity.
        </p>

        <form action="" method="POST">
            <div class="form-group" style="text-align: left;">
                <label>Enter Voter ID Number</label>
                <input type="text" name="gov_id" class="form-control" placeholder="Enter your ID exactly as registered" required>
            </div>
            
            <div class="alert" style="background: rgba(231, 76, 60, 0.2); padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: left;">
                <strong>&#9888; Warning:</strong><br>
                Once you click "Proceed", the voting session will begin. 
                Ensure you are in a private location. Using full-screen mode is mandatory.
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Verify & Open Ballot</button>
        </form>
        
        <a href="dashboard.php" style="display: block; margin-top: 20px; color: var(--text-muted);">Cancel</a>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
