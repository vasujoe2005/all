<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Date & Time - Luxury Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://dynamic-media-cdn.tripadvisor.com/media/photo-o/08/89/00/bb/the-chettinad.jpg?w=600&h=-1&s=1') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: black;
        }
        .datetime-form {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: black;
        }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.9);
            color: black;
        }
        h2 {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="datetime-form">
            <h2 class="text-center mb-4">Select Date & Time</h2>
            
            <form action="tables.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" 
                           min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Time</label>
                    <input type="time" class="form-control" id="time" name="time" required>
                    <small style="color: black;">Restaurant hours: 11:00 AM - 10:00 PM</small>
                </div>
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">Check Availability</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateMinTime() {
            const dateInput = document.getElementById('date');
            const timeInput = document.getElementById('time');
            const now = new Date();
            const currentHours = now.getHours();
            const currentMinutes = now.getMinutes();
            const currentTime = (currentHours < 10 ? '0' : '') + currentHours + ':' + (currentMinutes < 10 ? '0' : '') + currentMinutes;

            if (dateInput.value === new Date().toISOString().split('T')[0]) {
                timeInput.min = currentTime < '11:00' ? '11:00' : currentTime;
            } else {
                timeInput.min = '11:00';
            }
            timeInput.max = '22:00';
        }

        document.getElementById('date').addEventListener('change', updateMinTime);
        window.onload = updateMinTime;
    </script>
</body>
</html>
