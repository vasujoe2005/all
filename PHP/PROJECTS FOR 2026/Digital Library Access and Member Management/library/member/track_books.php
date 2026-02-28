<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin();

$message = '';
$issuedBooks = getUserIssuedBooks($pdo, $_SESSION['user_id']);
$user = getUserById($pdo, $_SESSION['user_id']);
$canReturnBooks = true; // Members can return books, fines are calculated upon return

// Handle book renewal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['renew_book'])) {
    $issue_id = (int)$_POST['issue_id'];

    // Get issue details
    $stmt = $pdo->prepare("SELECT * FROM issues WHERE id = ? AND user_id = ? AND status = 'approved'");
    $stmt->execute([$issue_id, $_SESSION['user_id']]);
    $issue = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($issue) {
        $pdo->beginTransaction();
        try {
            // Calculate new due date (extend by 14 days from current due date)
            $new_due_date = date('Y-m-d', strtotime($issue['due_date'] . ' +14 days'));

            // Update due date
            $stmt = $pdo->prepare("UPDATE issues SET due_date = ? WHERE id = ?");
            $stmt->execute([$new_due_date, $issue_id]);

            $pdo->commit();
            $message = "Book renewed successfully! New due date: " . $new_due_date;
            $issuedBooks = getUserIssuedBooks($pdo, $_SESSION['user_id']);
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Error renewing book.";
        }
    } else {
        $message = "Invalid renewal request.";
    }
}

// Handle book return
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_book'])) {
    $issue_id = (int)$_POST['issue_id'];

    // Get issue details
    $stmt = $pdo->prepare("SELECT * FROM issues WHERE id = ? AND user_id = ? AND status = 'approved'");
    $stmt->execute([$issue_id, $_SESSION['user_id']]);
    $issue = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($issue) {
        $pdo->beginTransaction();
        try {
            $return_date = date('Y-m-d');
            $fine = 0;

            // Calculate fine if returned after due date
            if (strtotime($return_date) > strtotime($issue['due_date'])) {
                $fine = calculateFine($issue['due_date'], $return_date);
            }

            // Update issue status to returned, set return date and fine
            $stmt = $pdo->prepare("UPDATE issues SET status = 'returned', return_date = ?, fine = ? WHERE id = ?");
            $stmt->execute([$return_date, $fine, $issue_id]);

            // Increase available quantity
            $stmt = $pdo->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?");
            $stmt->execute([$issue['book_id']]);

            // Add fine to user's total fine amount and set status to unpaid
            if ($fine > 0) {
                $stmt = $pdo->prepare("UPDATE users SET fine_amount = COALESCE(fine_amount, 0) + ?, fine_status = 'unpaid' WHERE id = ?");
                $stmt->execute([$fine, $_SESSION['user_id']]);
            }

            $pdo->commit();
            $message = "Book returned successfully!" . ($fine > 0 ? " Fine charged: ₹" . $fine : "");
            $issuedBooks = getUserIssuedBooks($pdo, $_SESSION['user_id']);
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Error returning book.";
        }
    } else {
        $message = "Invalid return request.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Borrowed Books - Member Dashboard</title>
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

        .message {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }

        .books-section {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .books-section h2 {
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

        .actions {
            white-space: nowrap;
        }

        .btn {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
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

        .btn:hover {
            background: linear-gradient(135deg, #229954, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #2980b9, #1f4e79);
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Track Borrowed Books</h1>
        <div>
            <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="books-section">
            <h2>Your Borrowed Books</h2>
            <?php if (empty($issuedBooks)): ?>
                <p>You have no borrowed books.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Fine Due</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($issuedBooks as $book): ?>
                            <?php
                            $fine_due = 0;
                            if ($book['status'] === 'approved' && strtotime($book['due_date']) < strtotime(date('Y-m-d'))) {
                                $fine_due = calculateFine($book['due_date'], date('Y-m-d'));
                            }
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><?php echo $book['issue_date']; ?></td>
                                <td><?php echo $book['due_date']; ?></td>
                                <td>
                                    <span class="status <?php echo $book['status']; ?>">
                                        <?php echo ucfirst($book['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $fine_due > 0 ? '₹' . $fine_due : '-'; ?></td>
                                <td class="actions">
                                    <?php if ($book['status'] === 'approved'): ?>
                                        <?php
                                        $days_until_due = ceil((strtotime($book['due_date']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                                        $can_renew = $days_until_due <= 2 && $days_until_due >= 0;
                                        ?>
                                        <?php if ($can_renew): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to renew this book for another 2 weeks?')">
                                                <input type="hidden" name="issue_id" value="<?php echo $book['id']; ?>">
                                                <button type="submit" name="renew_book" class="btn btn-secondary">Renew</button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($canReturnBooks): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to return this book?')">
                                                <input type="hidden" name="issue_id" value="<?php echo $book['id']; ?>">
                                                <button type="submit" name="return_book" class="btn">Return</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #e74c3c; font-size: 12px;">Payment confirmation required to return books</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
