<?php
include 'header.php';

$movie_id = $_GET['movie_id'];
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); // Default to today if no date is provided

// Check if the selected date is in the past
if (strtotime($date) < strtotime(date('Y-m-d'))) {
    $date = date('Y-m-d'); // Reset to today if the date is in the past
}

// Get movie details
$query = "SELECT * FROM movies WHERE id = $movie_id";
$result = mysqli_query($conn, $query);
$movie = mysqli_fetch_assoc($result);

// Get all shifts
$shifts = ['8:00 AM', '12:00 PM', '6:00 PM', '10:00 PM'];

// Get current shift from URL or default to first shift
$current_shift = isset($_GET['shift']) ? $_GET['shift'] : $shifts[0];

// Get booked seats for current shift and date
$query = "SELECT seat_number FROM bookings WHERE movie_id = $movie_id AND shift = '$current_shift' AND booking_date = '$date'";
$result = mysqli_query($conn, $query);
$booked_seats = [];
while($row = mysqli_fetch_assoc($result)) {
    $booked_seats[] = $row['seat_number'];
}
?>
<div class="container mt-5">
    <h2 class="mb-4">Select Seats</h2>
    <div class="card mb-4">
        <div class="card-body">
            <h5><?php echo htmlspecialchars($movie['title']); ?></h5>
            <div class="shifts-selector mb-3">
                <?php foreach($shifts as $shift): ?>
                    <a href="?movie_id=<?php echo $movie_id; ?>&shift=<?php echo urlencode($shift); ?>&date=<?php echo $date; ?>" 
                       class="btn btn-<?php echo ($shift === $current_shift) ? 'primary' : 'outline-primary'; ?> me-2">
                        <?php echo htmlspecialchars($shift); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="date-selector mb-3">
                <label for="date">Select Date:</label>
                <input type="date" id="date" value="<?php echo $date; ?>" min="<?php echo date('Y-m-d'); ?>" onchange="changeDate(this.value)">
            </div>
        </div>
    </div>
    <div class="seat-container text-center">
        <div class="screen mb-5">
            <p class="text-white pt-2">SCREEN</p>
        </div>
        <div class="seat-info mb-4">
            <span class="me-3"><div class="seat d-inline-block"></div> Available</span>
            <span class="me-3"><div class="seat selected d-inline-block"></div> Selected</span>
            <span><div class="seat booked d-inline-block"></div> Booked</span>
        </div>
        <?php for($row = 'A'; $row <= 'J'; $row++): ?>
            <div class="seat-row">
                <span class="row-label me-2"><?php echo $row; ?></span>
                <?php for($col = 1; $col <= 10; $col++): ?>
                    <?php 
                        $seat = $row . $col;
                        $price = ($row <= 'E') ? 350 : 200;
                        $is_booked = in_array($seat, $booked_seats);
                    ?>
                    <div class="seat <?php echo $is_booked ? 'booked' : ''; ?>"
                        data-seat="<?php echo $seat; ?>"
                        data-price="<?php echo $price; ?>"
                        title="Seat <?php echo $seat; ?> - ₹<?php echo $price; ?>">
                        <?php echo $col; ?>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endfor; ?>
        <div class="mt-4">
            <p>Selected Seats: <span id="selected_seats_display">None</span></p>
            <p>Total Amount: ₹<span id="total_amount">0</span></p>
            <form action="process_booking.php" method="POST">
                <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">
                <input type="hidden" name="shift" value="<?php echo $current_shift; ?>">
                <input type="hidden" name="date" value="<?php echo $date; ?>"> <!-- Hidden input for date -->
                <input type="hidden" name="selected_seats" id="selected_seats">
                <input type="hidden" name="total_price" id="total_price"> <!-- Hidden input for total price -->
                
                <div class="booking-form mt-4" id="booking_form" style="display: none;">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" name="phone" class="form-control" placeholder="Your Phone" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="button" class="btn btn-primary" id="proceed_btn" disabled>Proceed to Book</button>
                <button type="submit" class="btn btn-success" id="confirm_btn" style="display: none;">Confirm Booking</button>
            </form>
        </div>
    </div>
</div>

<script>
function changeDate(date) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('date', date);
    window.location.search = urlParams.toString();
}

document.querySelectorAll('.seat:not(.booked)').forEach(seat => {
    seat.addEventListener('click', () => {
        // Toggle the selected class
        seat.classList.toggle('selected');
        updateSelection();
    });

    // Add hover event for price display
    seat.addEventListener('mouseenter', () => {
        const price = seat.dataset.price;
        seat.setAttribute('title', `Seat ${seat.dataset.seat} - ₹${price}`);
    });
});

function updateSelection() {
    const selectedSeats = document.querySelectorAll('.seat.selected');
    const seats = Array.from(selectedSeats).map(s => s.dataset.seat);
    
    // Calculate total amount based on selected seats
    const totalAmount = Array.from(selectedSeats).reduce((sum, seat) => {
        const price = parseFloat(seat.dataset.price); // Ensure price is parsed as a float
        if (!isNaN(price)) {
            return sum + price; // Add the price of each selected seat
        }
        return sum; // If price is NaN, just return the current sum
    }, 0);
    
    // Update the displayed selected seats
    document.getElementById('selected_seats_display').textContent = seats.length ? seats.join(' ') : 'None';
    
    // Update the total amount display
    document.getElementById('total_amount').textContent = totalAmount.toFixed(2);
    
    // Set the hidden input value for selected seats
    document.getElementById('selected_seats').value = seats.join(',');
    
    // Set the hidden input value for total price
    document.getElementById('total_price').value = totalAmount.toFixed(2); // Update total price input

    // Enable or disable the proceed button based on selection
    const proceedBtn = document.getElementById('proceed_btn');
    proceedBtn.disabled = seats.length === 0;

    // Show the booking form if seats are selected
    const bookingForm = document.getElementById('booking_form');
    bookingForm.style.display = seats.length > 0 ? 'block' : 'none';
}

// Add event listener for the proceed button
document.getElementById('proceed_btn').addEventListener('click', () => {
    // Submit the form to proceed to booking confirmation
    document.querySelector('form').submit();
});
</script>
<?php include 'footer.php'; ?>