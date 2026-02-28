<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireLogin();
requireAdmin();

$message = '';
$books = getAllBooks($pdo);
$categories = getAllCategories($pdo);

// Handle add book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $title = sanitize($_POST['title']);
    $author = sanitize($_POST['author']);
    $isbn = sanitize($_POST['isbn']);
    $category_id = (int)$_POST['category_id'];
    $quantity = (int)$_POST['quantity'];
    $description = sanitize($_POST['description']);

    if (empty($title) || empty($author) || empty($category_id) || $quantity <= 0) {
        $message = "Please fill in all required fields.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO books (title, author, isbn, category_id, quantity, available_quantity, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $author, $isbn, $category_id, $quantity, $quantity, $description])) {
            $message = "Book added successfully!";
            $books = getAllBooks($pdo);
        } else {
            $message = "Error adding book.";
        }
    }
}

// Handle edit book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_book'])) {
    $book_id = (int)$_POST['book_id'];
    $title = sanitize($_POST['title']);
    $author = sanitize($_POST['author']);
    $isbn = sanitize($_POST['isbn']);
    $category_id = (int)$_POST['category_id'];
    $quantity = (int)$_POST['quantity'];
    $description = sanitize($_POST['description']);

    if (empty($title) || empty($author) || empty($category_id) || $quantity <= 0) {
        $message = "Please fill in all required fields.";
    } else {
        // Get current quantity
        $stmt = $pdo->prepare("SELECT quantity, available_quantity FROM books WHERE id = ?");
        $stmt->execute([$book_id]);
        $current = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $quantity_diff = $quantity - $current['quantity'];
        $new_available = $current['available_quantity'] + $quantity_diff;
        
        if ($new_available < 0) {
            $message = "Cannot reduce quantity below current issued books.";
        } else {
            $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, category_id = ?, quantity = ?, available_quantity = ?, description = ? WHERE id = ?");
            if ($stmt->execute([$title, $author, $isbn, $category_id, $quantity, $new_available, $description, $book_id])) {
                $message = "Book updated successfully!";
                $books = getAllBooks($pdo);
            } else {
                $message = "Error updating book.";
            }
        }
    }
}

// Handle delete book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_book'])) {
    $book_id = (int)$_POST['book_id'];
    
    // Check if book has active issues
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM issues WHERE book_id = ? AND status IN ('pending', 'approved')");
    $stmt->execute([$book_id]);
    $activeIssues = $stmt->fetchColumn();
    
    if ($activeIssues > 0) {
        $message = "Cannot delete book with active issues.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        if ($stmt->execute([$book_id])) {
            $message = "Book deleted successfully!";
            $books = getAllBooks($pdo);
        } else {
            $message = "Error deleting book.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - Admin Dashboard</title>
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

        .add-book-section, .edit-book-section {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .add-book-section h2, .edit-book-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 16px 18px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.9);
        }

        .form-group input[type="text"]:focus,
        .form-group input[type="number"]:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            background: white;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn:hover {
            background: linear-gradient(135deg, #229954, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #2980b9, #1f4e79);
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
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

        .actions {
            white-space: nowrap;
        }

        .edit-form {
            display: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Manage Books</h1>
        <div>
            <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="add-book-section">
            <h2>Add New Book</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="author">Author *</label>
                    <input type="text" id="author" name="author" required>
                </div>
                
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" name="isbn">
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="1" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                
                <button type="submit" name="add_book" class="btn">Add Book</button>
            </form>
        </div>

        <div class="books-section">
            <h2>Books Inventory</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo htmlspecialchars($book['category_name']); ?></td>
                            <td><?php echo $book['quantity']; ?></td>
                            <td><?php echo $book['available_quantity']; ?></td>
                            <td class="actions">
                                <button onclick="editBook(<?php echo $book['id']; ?>, '<?php echo addslashes($book['title']); ?>', '<?php echo addslashes($book['author']); ?>', '<?php echo addslashes($book['isbn']); ?>', <?php echo $book['category_id']; ?>, <?php echo $book['quantity']; ?>, '<?php echo addslashes($book['description']); ?>')" class="btn btn-secondary">Edit</button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this book?')">
                                    <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                    <button type="submit" name="delete_book" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="edit-book-section" id="editSection" style="display: none;">
            <h2>Edit Book</h2>
            <form method="POST" id="editForm">
                <input type="hidden" id="edit_book_id" name="book_id">
                
                <div class="form-group">
                    <label for="edit_title">Title *</label>
                    <input type="text" id="edit_title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_author">Author *</label>
                    <input type="text" id="edit_author" name="author" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_isbn">ISBN</label>
                    <input type="text" id="edit_isbn" name="isbn">
                </div>
                
                <div class="form-group">
                    <label for="edit_category_id">Category *</label>
                    <select id="edit_category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_quantity">Quantity *</label>
                    <input type="number" id="edit_quantity" name="quantity" min="1" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description"></textarea>
                </div>
                
                <button type="submit" name="edit_book" class="btn">Update Book</button>
                <button type="button" onclick="cancelEdit()" class="btn btn-secondary">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function editBook(id, title, author, isbn, categoryId, quantity, description) {
            document.getElementById('edit_book_id').value = id;
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_author').value = author;
            document.getElementById('edit_isbn').value = isbn;
            document.getElementById('edit_category_id').value = categoryId;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('edit_description').value = description;
            document.getElementById('editSection').style.display = 'block';
            document.getElementById('editSection').scrollIntoView();
        }

        function cancelEdit() {
            document.getElementById('editSection').style.display = 'none';
        }
    </script>
</body>
</html>
