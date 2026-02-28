<?php
require '../config/db.php';
require '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$election_id = isset($_GET['election_id']) ? $_GET['election_id'] : null;

// 1. Validate Election ID
if (!$election_id) {
    redirect('dashboard.php');
}

// 2. Validate Session Verification (Must have passed verify_gov_id.php)
if (!isset($_SESSION['verified_election_' . $election_id])) {
    setFlash("Security check failed. Please verify your ID.", "error");
    redirect("verify_gov_id.php?election_id=$election_id");
}

// 3. Fetch Election & Check Status
$stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ?");
$stmt->execute([$election_id]);
$election = $stmt->fetch();

$now = time();
$start = strtotime($election['start_time']);
$end = strtotime($election['end_time']);

if ($now < $start || $now > $end) {
    setFlash("This election is not currently active.", "error");
    redirect('dashboard.php');
}

// 4. Check if already voted
$stmt = $pdo->prepare("SELECT count(*) FROM votes WHERE voter_id = ? AND election_id = ?");
$stmt->execute([$user_id, $election_id]);
if ($stmt->fetchColumn() > 0) {
    setFlash("You have already voted in this election.", "error");
    redirect('dashboard.php');
}

// 5. Handle Vote Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['vote_candidate_id'])) {
        $candidate_id = $_POST['vote_candidate_id'];
        
        try {
            $pdo->beginTransaction();

            $salt = bin2hex(random_bytes(16));
            $vote_hash = hash('sha256', $candidate_id . microtime() . $salt);
            
            $stmt = $pdo->prepare("INSERT INTO votes (voter_id, election_id, candidate_id, vote_hash) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $election_id, $candidate_id, $vote_hash]);

            $pdo->commit();
            
            // Clean up verification session
            unset($_SESSION['verified_election_' . $election_id]);

            setFlash("Your vote is sent successfully.", "success");
            redirect('dashboard.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            setFlash("Voting failed: " . $e->getMessage(), "error");
        }
    }
}

// Fetch Candidates for THIS election
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE election_id = ?");
$stmt->execute([$election_id]);
$candidates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Ballot - <?php echo htmlspecialchars($election['title']); ?></title>
    <link rel="stylesheet" href="/2025/vote/assets/css/style.css">
    <style>
        body { background: #000; overflow-x: hidden; } /* Darker 'secure' mode */
        .secure-header {
            background: #111;
            padding: 15px;
            text-align: center;
            border-bottom: 2px solid var(--accent-color);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
    </style>
</head>
<body id="ballot-body">

    <div class="secure-header">
        <h2 style="color: white; font-size: 1.2rem;">&#128274; SECURE VOTING MODE | <?php echo htmlspecialchars($election['title']); ?></h2>
        <div style="color: var(--text-muted); font-size: 0.8rem;">CONFIDENTIAL • ENCRYPTED • ONE-TIME</div>
    </div>

    <div class="container" style="padding: 40px 20px;">
        <div style="display: flex; flex-direction: column; gap: 20px; max-width: 900px; margin: 0 auto;">
            <?php foreach ($candidates as $candidate): ?>
                <div class="glass-card candidate-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: row; border: 1px solid rgba(255,255,255,0.1); min-height: 220px;">
                    <!-- Image Section (Left) -->
                    <div style="width: 250px; background-image: url('<?php echo $candidate['photo']; ?>'); background-size: cover; background-position: center; flex-shrink: 0;"></div>
                    
                    <!-- Content Section (Right) -->
                    <div style="padding: 25px; flex: 1; display: flex; flex-direction: column; background: rgba(0,0,0,0.4); justify-content: space-between;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <h3 style="margin-bottom: 5px; font-size: 1.8rem;"><?php echo htmlspecialchars($candidate['name']); ?></h3>
                                    <p style="color: var(--accent-color); font-weight: 500; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; font-size: 1.1rem;"><?php echo htmlspecialchars($candidate['party']); ?></p>
                                </div>
                                <div style="display: none; padding: 5px 10px; background: rgba(255,255,255,0.1); border-radius: 4px;">
                                    <!-- Optional Badge area -->
                                </div>
                            </div>
                            
                            <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                <p style="font-style: italic; color: #ccc; font-size: 1.05rem; line-height: 1.5;">"<?php echo htmlspecialchars($candidate['manifesto']); ?>"</p>
                            </div>
                        </div>

                        <form action="" method="POST" style="align-self: flex-end; width: 100%;">
                            <input type="hidden" name="vote_candidate_id" value="<?php echo $candidate['id']; ?>">
                            <button type="button" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.2rem; display: flex; justify-content: center; align-items: center; gap: 10px;" onclick="confirmVote('<?php echo $candidate['name']; ?>', this.form)">
                                <span>VOTE FOR <?php echo strtoupper(explode(' ', $candidate['name'])[0]); ?></span>
                                <span style="background: rgba(255,255,255,0.2); width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 0.8rem;">&rarr;</span>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <style>
            @media(max-width: 768px) {
                .candidate-card {
                    flex-direction: column !important;
                }
                .candidate-card > div:first-child {
                    width: 100% !important;
                    height: 250px;
                }
            }
        </style>
    </div>

    <script>
        // Enforce Full Screen
        document.body.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(e => {
                    console.log("Fullscreen blocked");
                });
            }
        });

        // Attempt on load (often blocked by browsers without interaction, but worth a try)
        window.onload = function() {
            // document.documentElement.requestFullscreen(); 
        };

        function confirmVote(name, form) {
            if(confirm("CONFIRMATION REQUIRED:\n\nYou are about to cast your vote for " + name + ".\n\nThis action is IRREVERSIBLE.\nAre you sure?")) {
                form.submit();
            }
        }
        
        // Disable Right Click
        document.addEventListener('contextmenu', event => event.preventDefault());
    </script>
</body>
</html>
