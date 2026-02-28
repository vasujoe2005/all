<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $layout_type = (int)$_POST['layout_type']; // 800 or 1500

    if (empty($name) || empty($location)) {
        flash('error', 'Name and Location are required');
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Calculate Seats & Prepare Data
            $seats_data = [];
            $total_capacity = 0;
            $current_row_seats = 50;
            $row = 1;

            $target_capacity = $layout_type;
            
            while ($total_capacity < $target_capacity) {
                // Determine Zone & Price
                $zone = 'Regular';
                $price = 1500;

                if ($layout_type == 800) {
                    if ($row == 1) {
                        $zone = 'VIP'; $price = 5500;
                    } elseif ($row <= 3) {
                        $zone = 'Premium'; $price = 3000;
                    }
                } else { // 1500
                    if ($row <= 2) {
                        $zone = 'VIP'; $price = 5500;
                    } elseif ($row <= 6) {
                        $zone = 'Premium'; $price = 3000;
                    }
                }

                // Generate seats for this row
                for ($s = 1; $s <= $current_row_seats; $s++) {
                    $seat_num = "R$row-$s";
                    $seats_data[] = [$zone, $seat_num, $price];
                }

                $total_capacity += $current_row_seats;
                $current_row_seats += 10;
                $row++;
            }

            // 2. Create Stadium
            $stmt = $pdo->prepare("INSERT INTO stadiums (name, location, capacity) VALUES (?, ?, ?)");
            $stmt->execute([$name, $location, $total_capacity]);
            $stadium_id = $pdo->lastInsertId();

            // 3. Insert Seats
            $stmt_seat = $pdo->prepare("INSERT INTO seats (stadium_id, zone, seat_number, price) VALUES (?, ?, ?, ?)");
            foreach ($seats_data as $seat) {
                $stmt_seat->execute([$stadium_id, $seat[0], $seat[1], $seat[2]]);
            }

            $pdo->commit();
            flash('success', "Stadium created with $total_capacity seats generated ($layout_type Layout).");
            header("Location: seat_layout.php?stadium_id=$stadium_id");
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            flash('error', 'Failed to create stadium: ' . $e->getMessage());
        }
    }
}

require_once '../includes/header.php';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h2>Add New Stadium</h2>
    <div class="card">
        <?php echo flash('error'); ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Stadium Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Wankhede Stadium" required>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" class="form-control" placeholder="e.g. Mumbai" required>
            </div>
            <div class="form-group">
                <label>Stadium Layout Strategy</label>
                <select name="layout_type" class="form-control" required>
                    <option value="800">Standard Ring (Approx 800 Seats)</option>
                    <option value="1500">Grand Ring (Approx 1500 Seats)</option>
                </select>
                <small class="text-muted" style="display:block; margin-top:5px; color:#666;">
                    <strong>Standard:</strong> 800 seats total. Inner row VIP, next 2 Premium, rest Regular.<br>
                    <strong>Grand:</strong> 1500 seats total. Inner 2 rows VIP, next 4 Premium, rest Regular.
                </small>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Stadium & Generate Seats</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
