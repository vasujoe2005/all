<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php?role=client");
    exit();
}
include 'db_connection.php';

// Get all categories for filter
$categories = $conn->query("SELECT * FROM categories ORDER BY name");

// Handle search
$search_results = [];
$search_query = "";
$category_filter = "";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])) {
    $search_query = $_GET['search'];
    $category_filter = $_GET['category'] ?? '';

    $sql = "SELECT u.id, u.name, u.phone, u.email, c.name as category_name, wp.skills, wp.experience, wp.rating, wp.availability
            FROM users u
            JOIN worker_profiles wp ON u.id = wp.worker_id
            JOIN categories c ON wp.category_id = c.id
            WHERE u.role = 'worker'";

    $params = [];
    $types = "";

    if (!empty($search_query)) {
        $sql .= " AND (u.name LIKE ? OR c.name LIKE ? OR wp.skills LIKE ?)";
        $params[] = "%$search_query%";
        $params[] = "%$search_query%";
        $params[] = "%$search_query%";
        $types .= "sss";
    }

    if (!empty($category_filter)) {
        $sql .= " AND wp.category_id = ?";
        $params[] = $category_filter;
        $types .= "i";
    }

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $search_results = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Workers</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 15px 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 1200px;
        }
        nav h1 {
            color: white;
            font-weight: 300;
            font-size: 1.5rem;
        }
        nav .back-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        nav .back-link:hover {
            color: white;
        }
        .search-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 1200px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        .search-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .search-form {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
            align-items: center;
        }
        .search-form input, .search-form select {
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            flex: 1;
            min-width: 200px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .search-form input:focus, .search-form select:focus {
            outline: none;
            border-color: #667eea;
        }
        .search-form button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .search-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .worker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        .worker-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }
        .worker-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .worker-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .worker-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 1.3rem;
        }
        .worker-card p {
            margin: 8px 0;
            color: #666;
            line-height: 1.5;
        }
        .rating {
            color: #ffc107;
            font-size: 1.2rem;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
            margin-top: 15px;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
        }
        .no-results {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
            grid-column: 1 / -1;
        }
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            .search-container {
                margin: 20px;
                padding: 30px 20px;
            }
            .search-form {
                flex-direction: column;
                align-items: stretch;
            }
            .search-form input, .search-form select {
                min-width: auto;
            }
            .worker-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <h1>Search Workers</h1>
        <a href="client_dashboard.php" class="back-link">&larr; Back to Dashboard</a>
    </nav>
    <div class="search-container">
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search by name, category, or skills" value="<?php echo htmlspecialchars($search_query); ?>">
            <select name="category">
                <option value="">All Categories</option>
                <?php while ($category = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo ($category_filter == $category['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Search</button>
        </form>

        <div class="worker-grid">
            <?php if ($search_results && $search_results->num_rows > 0): ?>
                <?php while ($worker = $search_results->fetch_assoc()): ?>
                    <div class="worker-card">
                        <h3><?php echo htmlspecialchars($worker['name']); ?></h3>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($worker['category_name']); ?></p>
                        <p><strong>Skills:</strong> <?php echo htmlspecialchars($worker['skills']); ?></p>
                        <p><strong>Experience:</strong> <?php echo $worker['experience']; ?> years</p>
                        <p><strong>Rating:</strong> <span class="rating"><?php echo str_repeat('★', round($worker['rating'])) . str_repeat('☆', 5 - round($worker['rating'])); ?></span> (<?php echo $worker['rating']; ?>)</p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($worker['phone']); ?></p>
                        <p><strong>Availability:</strong> <?php echo htmlspecialchars($worker['availability']); ?></p>
                        <a href="client_book.php?worker_id=<?php echo $worker['id']; ?>" class="btn">Book Now</a>
                    </div>
                <?php endwhile; ?>
            <?php elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])): ?>
                <p class="no-results">No workers found matching your search criteria.</p>
            <?php else: ?>
                <p class="no-results">Use the search form above to find workers.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
