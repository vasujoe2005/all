<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireAdmin();

$match_id = isset($_GET['match_id']) ? $_GET['match_id'] : null;

// Handle refresh request via AJAX for live updates
if (isset($_GET['ajax_bookings']) && $match_id) {
    // Fetch booked seat IDs
    $stmt = $pdo->prepare("
        SELECT bs.seat_id 
        FROM booked_seats bs 
        JOIN bookings b ON bs.booking_id = b.id 
        WHERE b.match_id = ?
    ");
    $stmt->execute([$match_id]);
    $booked_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode($booked_ids);
    exit;
}

$current_date = date('Y-m-d');
$matches = $pdo->query("SELECT m.*, s.name as stadium_name, s.location FROM matches m JOIN stadiums s ON m.stadium_id = s.id WHERE m.match_date >= '$current_date' ORDER BY m.match_date ASC")->fetchAll();

$raw_seats = [];
$booked_seat_ids = [];
$match_data = null;

if ($match_id) {
    $stmt = $pdo->prepare("SELECT m.*, s.name as stadium_name FROM matches m JOIN stadiums s ON m.stadium_id = s.id WHERE m.id = ?");
    $stmt->execute([$match_id]);
    $match_data = $stmt->fetch();

    if ($match_data) {
        // Fetch Seats
        $seats_stmt = $pdo->prepare("SELECT * FROM seats WHERE stadium_id = ? ORDER BY zone, seat_number");
        $seats_stmt->execute([$match_data['stadium_id']]);
        $raw_seats = $seats_stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Initial Booked Seats
        $booked_stmt = $pdo->prepare("
            SELECT bs.seat_id 
            FROM booked_seats bs 
            JOIN bookings b ON bs.booking_id = b.id 
            WHERE b.match_id = ?
        ");
        $booked_stmt->execute([$match_id]);
        $booked_seat_ids = $booked_stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}

require_once '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Live Match Monitor</h2>
    <form method="GET" style="display: inline-block;">
        <select name="match_id" class="form-control" onchange="this.form.submit()" style="display: inline-block; width: auto;">
            <option value="">-- Select Live Match --</option>
            <?php foreach ($matches as $m): ?>
                <option value="<?php echo $m['id']; ?>" <?php echo ($match_id == $m['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($m['team_a'] . ' vs ' . $m['team_b']); ?> (<?php echo $m['match_date']; ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if ($match_id && $match_data): ?>
    <div class="card">
        <h3><?php echo htmlspecialchars($match_data['team_a'] . ' vs ' . $match_data['team_b']); ?> <span class="badge badge-success" style="font-size: 0.6em; vertical-align: middle;">LIVE MONITORING</span></h3>
        <p><strong>Stadium:</strong> <?php echo htmlspecialchars($match_data['stadium_name']); ?></p>
        
        <div style="text-align: right; margin-bottom: 10px;">
            <span style="margin-right: 15px;"><span class="dot" style="background:#cfd8dc; width:10px; height:10px; display:inline-block; border-radius:50%;"></span> Booked</span>
            <span><span class="dot" style="background:#4CAF50; width:10px; height:10px; display:inline-block; border-radius:50%;"></span> Available</span>
        </div>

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
                    foreach ($raw_seats as $seat) {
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

                            $is_booked = in_array($seat['id'], $booked_seat_ids);
                            $bookedClass = $is_booked ? 'booked' : 'available';

                            $zoneClass = 'zone-regular';
                            if (stripos($seat['zone'], 'VIP') !== false) $zoneClass = 'zone-vip';
                            elseif (stripos($seat['zone'], 'Premium') !== false) $zoneClass = 'zone-premium';

                            // Extract number
                            $displayNum = '';
                            $parts = explode('-', $seat['seat_number']);
                            if (count($parts) > 1) $displayNum = $parts[1];
                            else $displayNum = $seat['seat_number'];

                            echo "<div class='seat $bookedClass $zoneClass'
                                    id='seat-{$seat['id']}'
                                    title='{$seat['zone']} | {$seat['seat_number']}'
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
    </div>

    <style>
        :root { --stadium-bg: #eceff1; --pitch-green: #43A047; --track-grey: #cfd8dc; }
        .stadium-wrapper { background: var(--stadium-bg); min-height: 600px; padding: 20px; border-radius: 10px; position: relative; overflow: auto; display: flex; justify-content: center; align-items: center; }
        .stadium-layout { position: relative; width: 1800px; height: 1800px; transform: scale(1.1); transform-origin: center center; flex-shrink: 0; }
        .pitch, .track-oval, .seats-container { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
        .track-oval { width: 500px; height: 380px; background-color: var(--track-grey); border-radius: 50%; box-shadow: 0 0 0 10px rgba(255,255,255,0.5); }
        .pitch { width: 380px; height: 260px; background-color: var(--pitch-green); border-radius: 50%; border: 4px solid rgba(255,255,255,0.8); z-index: 2; display: flex; justify-content: center; align-items: center; }
        .pitch-strip { width: 60px; height: 180px; background-color: #dcedc8; border: 1px solid rgba(255,255,255,0.5); position: relative; }
        .crease { position: absolute; left: 0; right: 0; height: 1px; background: white; } .crease.top { top: 20px; } .crease.bottom { bottom: 20px; }
        .stumps { position: absolute; width: 10px; height: 3px; background: #333; left: 50%; transform: translateX(-50%); } .stumps.top { top: 18px; } .stumps.bottom { bottom: 18px; }
        .seats-container { width: 100%; height: 100%; pointer-events: none; z-index: 5; }
        .seat { position: absolute; width: 24px; height: 20px; background-color: #90a4ae; border-radius: 4px; display: flex; justify-content: center; align-items: center; font-size: 9px; font-weight: bold; color: rgba(0,0,0,0.7); pointer-events: auto; transition: background-color 0.5s; }
        .seat.zone-vip { background-color: #FFD700; border: 1px solid #FBC02D; color: #5d4037; }
        .seat.zone-premium { background-color: #FF7043; border: 1px solid #F4511E; color: #3e2723; }
        .seat.zone-regular { background-color: #66BB6A; border: 1px solid #43A047; color: #1b5e20; }
        .seat.booked { background-color: #cfd8dc !important; border-color: #ccc !important; color: rgba(0,0,0,0.2) !important; cursor: default; }
    </style>

    <script>
        // Poll for updates every 3 seconds
        setInterval(function() {
            const matchId = '<?php echo $match_id; ?>';
            fetch(`live_monitor.php?match_id=${matchId}&ajax_bookings=1`)
                .then(response => response.json())
                .then(bookedIds => {
                    // Convert to Set of strings for robust comparison
                    const bookedSet = new Set(bookedIds.map(id => String(id)));
                    
                    document.querySelectorAll('.seat').forEach(seat => {
                        const id = seat.id.replace('seat-', '');
                        if (bookedSet.has(id)) {
                            seat.classList.add('booked');
                        } else {
                            seat.classList.remove('booked');
                        }
                    });
                });
        }, 3000);
    </script>

<?php else: ?>
    <div class="card" style="text-align: center; padding: 4rem; color: #666;">
        <p>Please select a live match from the dropdown to start monitoring.</p>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
