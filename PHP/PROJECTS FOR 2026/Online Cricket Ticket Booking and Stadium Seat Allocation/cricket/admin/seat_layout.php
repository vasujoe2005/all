<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireAdmin();

$selected_stadium_id = isset($_GET['stadium_id']) ? $_GET['stadium_id'] : null;

// Handle Bulk Seat Addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_bulk_seats'])) {
    $stadium_id = $_POST['stadium_id'];
    
    // Arrays of inputs
    $zones = $_POST['zones'];     // e.g. ['VIP', 'Premium']
    $prefixes = $_POST['prefixes']; // e.g. ['A', 'B']
    $counts = $_POST['counts'];     // e.g. [10, 20]
    $prices = $_POST['prices'];     // e.g. [5000, 2000]

    $total_added = 0;
    
    $sql = "INSERT IGNORE INTO seats (stadium_id, zone, seat_number, price) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    for ($i = 0; $i < count($zones); $i++) {
        $zone = $zones[$i];
        $prefix = $prefixes[$i];
        $count = (int)$counts[$i];
        $price = (float)$prices[$i];

        // Skip empty rows
        if (empty($zone) || empty($prefix) || $count <= 0) continue;

        for ($j = 1; $j <= $count; $j++) {
            $seat_num = $prefix . $j;
            if($stmt->execute([$stadium_id, $zone, $seat_num, $price])) {
                $total_added++;
            }
        }
    }
    
    flash('success', "Successfully generated $total_added seats across selected zones.");
    header("Location: seat_layout.php?stadium_id=$stadium_id");
    exit();
}

$stadiums = $pdo->query("SELECT * FROM stadiums")->fetchAll();

// Fetch seats for visualization if specific stadium is selected
$seats = [];
if ($selected_stadium_id) {
    $stmt = $pdo->prepare("SELECT * FROM seats WHERE stadium_id = ? ORDER BY zone, seat_number");
    $stmt->execute([$selected_stadium_id]);
    $seats = $stmt->fetchAll();
}

require_once '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Stadium Layout Manager</h2>
    <a href="add_stadium.php" class="btn btn-secondary">+ Add New Stadium</a>
</div>

<?php echo flash('success'); ?>
<?php echo flash('error'); ?>

<!-- Stadium Selection -->
<div class="card">
    <form method="GET" action="" style="display: flex; gap: 20px; align-items: end;">
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <label>Select Stadium to Manage</label>
            <select name="stadium_id" class="form-control" onchange="this.form.submit()">
                <option value="">-- Choose Stadium --</option>
                <?php foreach ($stadiums as $s): ?>
                    <option value="<?php echo $s['id']; ?>" <?php echo ($selected_stadium_id == $s['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['name']); ?> (<?php echo htmlspecialchars($s['location']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Load Layout</button>
    </form>
</div>

<?php if ($selected_stadium_id): ?>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
    
    <!-- Visual Layout Layout (Full Width) -->
    <div class="card" style="grid-column: 1 / -1;">
        <h3>Stadium Layout Preview</h3>
        
        <?php if (empty($seats)): ?>
            <div style="text-align: center; padding: 4rem; color: #999;">
                <p>No seats generated for this stadium.</p>
            </div>
        <?php else: ?>
            
            <div class="stadium-wrapper">
                <div class="stadium-layout">
                    <!-- Pitch -->
                    <div class="pitch">
                        <div class="pitch-strip">
                            <div class="crease top"></div>
                            <div class="crease bottom"></div>
                            <div class="stumps top"></div>
                            <div class="stumps bottom"></div>
                        </div>
                    </div>
                    <!-- Track -->
                    <div class="track-oval"></div>
                    <!-- Seats -->
                    <div class="seats-container">
                    <?php
                        $seatsByRow = [];
                        foreach ($seats as $seat) {
                            if (preg_match('/R(\d+)-/', $seat['seat_number'], $matches)) {
                                $rowNum = (int)$matches[1];
                                $seatsByRow[$rowNum][] = $seat;
                            } else {
                                $seatsByRow[0][] = $seat;
                            }
                        }
                        ksort($seatsByRow);

                        $baseRadiusX = 220; $baseRadiusY = 160; $rowSpacing = 30;

                        foreach ($seatsByRow as $rowNum => $rowSeats) {
                            // Sort numerically
                            usort($rowSeats, function($a, $b) {
                                $numA = (int)substr(strrchr($a['seat_number'], "-"), 1);
                                $numB = (int)substr(strrchr($b['seat_number'], "-"), 1);
                                return $numA - $numB;
                            });

                            $count = count($rowSeats);
                            $rX = $baseRadiusX + (($rowNum - 1) * 35); 
                            $rY = $baseRadiusY + (($rowNum - 1) * 35);
                            $step = 360 / $count;

                            foreach ($rowSeats as $i => $seat) {
                                $angle = $i * $step;
                                $rad = deg2rad($angle);
                                $x = $rX * cos($rad);
                                $y = $rY * sin($rad);
                                $rotation = $angle + 90;

                                $zoneClass = 'zone-regular';
                                if (stripos($seat['zone'], 'VIP') !== false) $zoneClass = 'zone-vip';
                                elseif (stripos($seat['zone'], 'Premium') !== false) $zoneClass = 'zone-premium';

                                // Extract number
                                $displayNum = '';
                                $parts = explode('-', $seat['seat_number']);
                                if (count($parts) > 1) $displayNum = $parts[1];
                                else $displayNum = $seat['seat_number'];

                                echo "<div class='seat available $zoneClass'
                                        title='{$seat['zone']} | {$seat['seat_number']} | ₹{$seat['price']}'
                                        style='
                                            left: calc(50% + {$x}px);
                                            top: calc(50% + {$y}px);
                                            transform: translate(-50%, -50%) rotate({$rotation}deg);
                                        '>
                                        $displayNum
                                    </div>";
                            }
                        }
                    ?>
                    </div>
                </div>
            </div>

            <style>
                /* Reused CSS from Seat Selection */
                :root { --stadium-bg: #eceff1; --pitch-green: #43A047; --track-grey: #cfd8dc; }
                .stadium-wrapper { background: var(--stadium-bg); min-height: 600px; padding: 20px; border-radius: 10px; position: relative; overflow: auto; display: flex; justify-content: center; align-items: center; }
                .stadium-layout { position: relative; width: 1800px; height: 1800px; transform: scale(1.1); transform-origin: center center; flex-shrink: 0; } 
                .pitch, .track-oval, .seats-container { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
                .track-oval { width: 500px; height: 380px; background-color: var(--track-grey); border-radius: 50%; box-shadow: 0 0 0 10px rgba(255,255,255,0.5); }
                .pitch { width: 380px; height: 260px; background-color: var(--pitch-green); border-radius: 50%; border: 4px solid rgba(255,255,255,0.8); z-index: 2; display: flex; justify-content: center; align-items: center; }
                .pitch-strip { width: 60px; height: 180px; background-color: #dcedc8; border: 1px solid rgba(255,255,255,0.5); position: relative; }
                .crease { position: absolute; left: 0; right: 0; height: 1px; background: white; }
                .crease.top { top: 20px; } .crease.bottom { bottom: 20px; }
                .stumps { position: absolute; width: 10px; height: 3px; background: #333; left: 50%; transform: translateX(-50%); }
                .stumps.top { top: 18px; } .stumps.bottom { bottom: 18px; }
                .seats-container { width: 100%; height: 100%; pointer-events: none; z-index: 5; }
                .seat { position: absolute; width: 24px; height: 20px; background-color: #90a4ae; border-radius: 4px; display: flex; justify-content: center; align-items: center; font-size: 9px; font-weight: bold; color: rgba(0,0,0,0.7); pointer-events: auto; }
                .seat.zone-vip { background-color: #FFD700; border: 1px solid #FBC02D; color: #5d4037; }
                .seat.zone-premium { background-color: #FF7043; border: 1px solid #F4511E; color: #3e2723; }
                .seat.zone-regular { background-color: #66BB6A; border: 1px solid #43A047; color: #1b5e20; }
                .seat:hover { z-index: 100; transform: inherit !important; scale: 1.5; box-shadow: 0 0 10px rgba(0,0,0,0.2); }
            </style>
        <?php endif; ?>
    </div>

</div>

<script>
function addRow() {
    const container = document.getElementById('rows-container');
    const newRow = document.createElement('div');
    newRow.className = 'zone-row';
    newRow.style = 'background: #f9f9f9; padding: 10px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #eee;';
    newRow.innerHTML = `
        <div class="form-group" style="margin-bottom: 8px;">
            <select name="zones[]" class="form-control" style="padding: 5px;" required>
                <option value="VIP">VIP</option>
                <option value="Premium">Premium</option>
                <option value="Regular">Regular</option>
            </select>
        </div>
        <div style="display: flex; gap: 5px;">
            <div style="flex: 1;">
                <input type="text" name="prefixes[]" class="form-control" placeholder="Prefix" required style="padding: 5px;">
            </div>
            <div style="flex: 1;">
                <input type="number" name="counts[]" class="form-control" placeholder="Qty" min="1" max="100" required style="padding: 5px;">
            </div>
            <div style="flex: 1;">
                <input type="number" name="prices[]" class="form-control" placeholder="Price" required style="padding: 5px;">
            </div>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="color: red; border: none; background: none; font-size: 0.8em; margin-top: 5px; cursor: pointer;">Remove Row</button>
    `;
    container.appendChild(newRow);
}
</script>

<?php else: ?>
    <div style="text-align: center; margin-top: 4rem; color: #666;">
        <p>Please select a stadium above to start managing its layout.</p>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
