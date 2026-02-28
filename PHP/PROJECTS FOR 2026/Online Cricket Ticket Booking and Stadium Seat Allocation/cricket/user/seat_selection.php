<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
requireLogin();

if (!isset($_GET['match_id'])) {
    header("Location: matches.php");
    exit();
}

$match_id = $_GET['match_id'];

// Get Match Info
$stmt = $pdo->prepare("SELECT m.*, s.name as stadium_name FROM matches m JOIN stadiums s ON m.stadium_id = s.id WHERE m.id = ?");
$stmt->execute([$match_id]);
$match = $stmt->fetch();

if (!$match) {
    die("Match not found");
}

// Get Seats for the stadium
$seats_stmt = $pdo->prepare("SELECT * FROM seats WHERE stadium_id = ? ORDER BY zone, seat_number");
$seats_stmt->execute([$match['stadium_id']]);
$raw_seats = $seats_stmt->fetchAll(PDO::FETCH_ASSOC);

$all_seats = [];
foreach ($raw_seats as $seat) {
    $all_seats[$seat['zone']][] = $seat;
}

// Get Booked Seats for this match
$booked_stmt = $pdo->prepare("
    SELECT bs.seat_id 
    FROM booked_seats bs 
    JOIN bookings b ON bs.booking_id = b.id 
    WHERE b.match_id = ?
");
$booked_stmt->execute([$match_id]);
$booked_seat_ids = $booked_stmt->fetchAll(PDO::FETCH_COLUMN);

require_once '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2><?php echo htmlspecialchars($match['team_a'] . ' vs ' . $match['team_b']); ?></h2>
        <p class="text-muted"><?php echo htmlspecialchars($match['stadium_name']); ?> | <?php echo $match['match_date']; ?> <?php echo $match['match_time']; ?></p>
    </div>
    <div class="legend">
        <div class="legend-item"><div class="dot" style="background: var(--seat-available);"></div> Available</div>
        <div class="legend-item"><div class="dot" style="background: var(--seat-booked);"></div> Booked</div>
        <div class="legend-item"><div class="dot" style="background: var(--seat-selected);"></div> Selected</div>
    </div>
</div>

<div class="stadium-container">
    
    <form action="payment.php" method="POST" id="bookingForm">
        <input type="hidden" name="match_id" value="<?php echo $match_id; ?>">
        
        <?php 
        $zones = array_keys($all_seats);
        $zoneCount = count($zones);
        
        $topZones = [];
        $bottomZones = [];
        $leftZones = [];
        $rightZones = [];
        
        if ($zoneCount > 0) $topZones[] = $zones[0];
        if ($zoneCount > 1) $bottomZones[] = $zones[1];
        if ($zoneCount > 2) $leftZones[] = $zones[2];
        if ($zoneCount > 3) $rightZones[] = $zones[3];
        for($i = 4; $i < $zoneCount; $i++) {
            $bottomZones[] = $zones[$i];
        }

        // Helper function (closure-like) to render zone with interactive seats
        // Note: Can't define function inside loop easily in this mixed context, better to loop inline or use variable
        ?>
        
                <!-- Main Stadium Wrapper -->
        <div class="stadium-wrapper">
            <div class="stadium-layout">
                
                <!-- The Green Pitch -->
                <div class="pitch">
                    <div class="pitch-strip">
                        <div class="crease top"></div>
                        <div class="crease bottom"></div>
                        <div class="stumps top"></div>
                        <div class="stumps bottom"></div>
                    </div>
                </div>

                <!-- The Grey "Concrete" Track/Base -->
                <div class="track-oval"></div>

                <!-- Seats Container -->
                <div class="seats-container">
                    <?php
                    // Grouping seats (Reuse existing logic)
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

                    // Elliptical Layout Settings
                    $baseRadiusX = 220; // Horizontal Width Radius for Row 1
                    $baseRadiusY = 160; // Vertical Height Radius for Row 1
                    $rowSpacing = 30;   // Distance between rows

                    foreach ($seatsByRow as $rowNum => $seats) {
                        // Sort seats numerically by number suffix
                        usort($seats, function($a, $b) {
                             $numA = (int)substr(strrchr($a['seat_number'], "-"), 1);
                             $numB = (int)substr(strrchr($b['seat_number'], "-"), 1);
                             return $numA - $numB;
                        });

                        $count = count($seats);
                        // Make outer rows larger ellipses
                        $rX = $baseRadiusX + (($rowNum - 1) * 35); 
                        $rY = $baseRadiusY + (($rowNum - 1) * 35);

                        $step = 360 / $count;

                        foreach ($seats as $i => $seat) {
                            $angle = $i * $step;
                            $rad = deg2rad($angle);

                            // Parametric Equation for Ellipse
                            $x = $rX * cos($rad);
                            $y = $rY * sin($rad);

                            // Rotation to face center (tangent + 90deg)
                            // For a simple ellipse, angle + 90 works 'okay', but for perfect orientation:
                            // We just rotate by the angle + 90 degrees to face outward/inward
                            $rotation = $angle + 90;

                            $is_booked = in_array($seat['id'], $booked_seat_ids);
                            $statusClass = $is_booked ? 'booked' : 'available';
                            
                            // Zone Styling
                            $zoneClass = 'zone-regular';
                            if (stripos($seat['zone'], 'VIP') !== false) $zoneClass = 'zone-vip';
                            elseif (stripos($seat['zone'], 'Premium') !== false) $zoneClass = 'zone-premium';

                            $tooltip = $seat['zone'] . " | Seat " . $seat['seat_number'] . " | ₹" . $seat['price'];
                            if ($is_booked) $tooltip .= " (Booked)";

                            // Extract just the number for display (e.g. "5" from "R1-5")
                            $displayNum = '';
                            $parts = explode('-', $seat['seat_number']);
                            if (count($parts) > 1) {
                                $displayNum = $parts[1];
                            } else {
                                $displayNum = $seat['seat_number']; // Fallback
                            }

                            // Offset to center (container center is 0,0 conceptually, we map to 50% 50%)
                            echo "<div class='seat $statusClass $zoneClass'
                                       title='$tooltip'
                                       data-id='{$seat['id']}'
                                       data-price='{$seat['price']}'
                                       onclick='toggleSeat(this)'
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
            :root {
                --stadium-bg: #eceff1;
                --pitch-green: #43A047;
                --track-grey: #cfd8dc;
                --seat-size: 16px;
            }

            .stadium-wrapper {
                background: var(--stadium-bg);
                min-height: 800px;
                padding: 40px;
                border-radius: 20px;
                box-shadow: inset 0 0 40px rgba(0,0,0,0.05);
                position: relative;
                overflow-x: auto; /* Enable horizontal scroll if needed */
                overflow-y: visible; /* Let page scroll vertically */
                height: auto;
                display: block; /* Use block to allow height expansion naturally */
                text-align: center; /* Center inline-block child */
            }

            .stadium-layout {
                position: relative;
                width: 1800px; 
                height: 1600px;
                display: inline-block;
                transform: scale(1.1); /* Maximum Zoom */
                transform-origin: top center;
                margin-top: 150px;
                margin-bottom: 3500px; /* Huge compensation for 3.0x scale growth */
            }

            /* Absolute Center Elements */
            .pitch, .track-oval, .seats-container {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }

            /* 1. The Concrete/Track Layer (Background for inner seats) */
            .track-oval {
                width: 500px;
                height: 380px;
                background-color: var(--track-grey);
                border-radius: 50%; /* Make it elliptical */
                box-shadow: 0 0 0 10px rgba(255,255,255,0.5); /* Inner Divider */
            }

            /* 2. The Pitch (Inner Green) */
            .pitch {
                width: 380px;
                height: 260px;
                background-color: var(--pitch-green);
                border-radius: 50%; /* Ellipse */
                border: 4px solid rgba(255,255,255,0.8);
                z-index: 2;
                box-shadow: inset 0 0 30px rgba(0,0,0,0.2);
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .pitch-strip {
                width: 60px;
                height: 180px;
                background-color: #dcedc8; /* Light clay/grass */
                border: 1px solid rgba(255,255,255,0.5);
                position: relative;
            }
            .crease {
                position: absolute;
                left: 0; right: 0;
                height: 1px;
                background: white;
            }
            .crease.top { top: 20px; }
            .crease.bottom { bottom: 20px; }
            .stumps {
                position: absolute;
                width: 10px; height: 3px; background: #333;
                left: 50%; transform: translateX(-50%);
            }
            .stumps.top { top: 18px; }
            .stumps.bottom { bottom: 18px; }

            /* 3. Seats */
            .seats-container {
                width: 100%;
                height: 100%;
                pointer-events: none; /* Let clicks pass through empty spaces */
                z-index: 5;
            }

            .seat {
                position: absolute;
                width: 24px; /* Slightly wider for text */
                height: 20px;
                background-color: #90a4ae; /* Default */
                border-radius: 4px;
                cursor: pointer;
                pointer-events: auto; /* Re-enable clicks */
                transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                box-shadow: 0 1px 3px rgba(0,0,0,0.2);
                
                /* Text Styling */
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 9px;
                font-family: sans-serif;
                font-weight: bold;
                color: rgba(0,0,0,0.7);
                user-select: none;
            }
            
            /* Rotate text back if needed? No, let it rotate with seat for now */

            .seat:after { /* Armrest detail removed to make space for text */
                content: none; 
            }

            .seat:hover {
                z-index: 100 !important;
                transform: inherit !important; 
                scale: 1.5; 
            }

            .seat.booked {
                background-color: #cfd8dc;
                opacity: 0.5;
                cursor: not-allowed;
                box-shadow: none;
                color: rgba(0,0,0,0.3);
            }
            
            .seat.available.zone-vip { background-color: #FFD700; border: 1px solid #FBC02D; color: #5d4037; } 
            .seat.available.zone-premium { background-color: #FF7043; border: 1px solid #F4511E; color: #3e2723; } 
            .seat.available.zone-regular { background-color: #66BB6A; border: 1px solid #43A047; color: #1b5e20; } 

            .seat.selected {
                background-color: #2962FF !important;
                border-color: #0D47A1 !important;
                box-shadow: 0 0 15px #2962FF;
                z-index: 10;
                color: white !important;
            }

        </style>

        <div id="selection-summary" class="card" style="position: fixed; bottom: 0; left: 0; right: 0; margin-bottom: 0; border-radius: 0; display: none; justify-content: space-between; align-items: center; padding: 1rem 10%;">
            <div>
                <strong>Selected Seats: </strong> <span id="selected-seats-display">0</span>
                <br>
                <strong>Total Price: </strong> ₹<span id="total-price">0</span>
            </div>
            <!-- Hidden inputs to store selected seat IDs -->
            <div id="hidden-inputs"></div>
            <button type="submit" class="btn btn-primary">Proceed to Pay</button>
        </div>
    </form>
</div>

<script>
    function toggleSeat(element) {
        if (element.classList.contains('booked')) return;
        
        element.classList.toggle('selected');
        updateSelection();
    }

    function updateSelection() {
        const selected = document.querySelectorAll('.seat.selected');
        const summary = document.getElementById('selection-summary');
        const displayCount = document.getElementById('selected-seats-display');
        const displayTotal = document.getElementById('total-price');
        const hiddenInputs = document.getElementById('hidden-inputs');

        let total = 0;
        let count = 0;
        hiddenInputs.innerHTML = '';

        selected.forEach(seat => {
            count++;
            total += parseFloat(seat.dataset.price);

            // Create hidden input
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'seats[]';
            input.value = seat.dataset.id;
            hiddenInputs.appendChild(input);
        });

        displayCount.innerText = count;
        displayTotal.innerText = total;

        if (count > 0) {
            summary.style.display = 'flex';
        } else {
            summary.style.display = 'none';
        }
    }
</script>

<?php require_once '../includes/footer.php'; ?>
