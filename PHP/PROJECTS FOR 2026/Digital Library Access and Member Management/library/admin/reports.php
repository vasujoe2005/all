
<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin();
requireAdmin();

// Get statistics
$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalMembers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
$approvedIssues = $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'approved'")->fetchColumn();
$pendingRequests = $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'pending'")->fetchColumn();
$returnedBooks = $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'returned'")->fetchColumn();

// Get fine statistics
$totalFines = $pdo->query("SELECT SUM(fine_amount) FROM users WHERE role = 'member' AND fine_status = 'paid'")->fetchColumn() ?: 0;
$pendingFines = $pdo->query("SELECT SUM(fine_amount) FROM users WHERE role = 'member' AND fine_status = 'unpaid'")->fetchColumn() ?: 0;

// Get members with unpaid fines
$membersWithFines = $pdo->query("SELECT id, username, fine_amount, fine_status FROM users WHERE role = 'member' AND fine_amount > 0 AND fine_status = 'unpaid' ORDER BY fine_amount DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get popular books (top 5 by issue count)
$popularBooks = $pdo->query("
    SELECT books.title, books.author, COUNT(issues.id) as issue_count
    FROM books
    JOIN issues ON books.id = issues.book_id
    WHERE issues.status IN ('approved', 'returned')
    GROUP BY books.id
    ORDER BY issue_count DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Get recent issues (last 10)
$recentIssues = $pdo->query("
    SELECT issues.*, users.username, books.title
    FROM issues
    JOIN users ON issues.user_id = users.id
    JOIN books ON issues.book_id = books.id
    ORDER BY issues.created_at DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #2c3e50;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .header h1 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
        }

        .logout-btn, .back-btn {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-left: 10px;
        }

        .logout-btn:hover, .back-btn:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .stat-card h3 {
            color: #34495e;
            margin-bottom: 15px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .stat-card .number {
            font-size: 48px;
            font-weight: 700;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .reports-section {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .reports-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }

        th {
            background: linear-gradient(135deg, #34495e, #2c3e50);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status.pending {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }

        .status.approved {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
        }

        .status.rejected {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        .status.returned {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reports</h1>
        <div>
            <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Books</h3>
                <div class="number"><?php echo $totalBooks; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Members</h3>
                <div class="number"><?php echo $totalMembers; ?></div>
            </div>
            <div class="stat-card">
                <h3>Approved Issues</h3>
                <div class="number"><?php echo $approvedIssues; ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending Requests</h3>
                <div class="number"><?php echo $pendingRequests; ?></div>
            </div>
            <div class="stat-card">
                <h3>Returned Books</h3>
                <div class="number"><?php echo $returnedBooks; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Fines Collected</h3>
                <div class="number">₹<?php echo $totalFines; ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending Fines</h3>
                <div class="number">₹<?php echo $pendingFines; ?></div>
            </div>
        </div>

        <div class="reports-section">
            <h2>Popular Books</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Times Issued</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($popularBooks as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo $book['issue_count']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="reports-section">
            <h2>Recent Issues</h2>
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Book Title</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentIssues as $issue): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($issue['username']); ?></td>
                            <td><?php echo htmlspecialchars($issue['title']); ?></td>
                            <td><?php echo $issue['issue_date']; ?></td>
                            <td><?php echo $issue['due_date']; ?></td>
                            <td>
                                <span class="status <?php echo $issue['status']; ?>">
                                    <?php echo ucfirst($issue['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="reports-section">
            <h2>Fine Management</h2>
            <?php if (empty($membersWithFines)): ?>
                <p>No members have pending fines.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Fine Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($membersWithFines as $member): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($member['username']); ?></td>
                                <td>₹<?php echo $member['fine_amount']; ?></td>
                                <td>
                                    <span class="status <?php echo $member['fine_status']; ?>">
                                        <?php echo ucfirst($member['fine_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button onclick="confirmPayment(<?php echo $member['id']; ?>, '<?php echo addslashes($member['username']); ?>')" class="btn btn-warning">Confirm Payment</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function confirmPayment(userId, username) {
            if (confirm('Are you sure you want to confirm payment for ' + username + '?')) {
                // Create a form to submit the payment confirmation request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'waive_fine.php';

                const userIdInput = document.createElement('input');
                userIdInput.type = 'hidden';
                userIdInput.name = 'user_id';
                userIdInput.value = userId;

                form.appendChild(userIdInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
