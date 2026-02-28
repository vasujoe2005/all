<?php
function getMonthCalendar($date) {
    $conn = getDBConnection();
    $year = date('Y', strtotime($date));
    $month = date('m', strtotime($date));
    
    $firstDay = date('Y-m-01', strtotime($date));
    $lastDay = date('Y-m-t', strtotime($date));
    
    // Get all schedules for the month
    $sql = "SELECT schedule_date, COUNT(*) as shift_count 
            FROM schedules 
            WHERE schedule_date BETWEEN ? AND ?
            GROUP BY schedule_date";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $firstDay, $lastDay);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $schedules = [];
    while ($row = $result->fetch_assoc()) {
        $schedules[$row['schedule_date']] = $row['shift_count'];
    }
    $conn->close();
    
    return [
        'year' => $year,
        'month' => $month,
        'firstDay' => $firstDay,
        'lastDay' => $lastDay,
        'schedules' => $schedules
    ];
}

$calendarData = getMonthCalendar($current_date);
$firstDayOfWeek = date('w', strtotime($calendarData['firstDay']));
$daysInMonth = date('t', strtotime($calendarData['firstDay']));
$today = date('Y-m-d');
?>

<div class="calendar-section">
    <h2>Monthly Calendar View</h2>
    <div class="calendar">
        <div class="calendar-header">
            <?php echo date('F Y', strtotime($calendarData['firstDay'])); ?>
        </div>
        
        <!-- Calendar header (days of week) -->
        <?php
        $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        foreach ($daysOfWeek as $day) {
            echo "<div class='calendar-day-header'>$day</div>";
        }
        ?>
        
        <!-- Empty cells before first day -->
        <?php for ($i = 0; $i < $firstDayOfWeek; $i++): ?>
            <div class="calendar-day empty"></div>
        <?php endfor; ?>
        
        <!-- Calendar days -->
        <?php for ($day = 1; $day <= $daysInMonth; $day++): 
            $currentDate = sprintf('%s-%02d', $calendarData['firstDay'], $day);
            $isToday = $currentDate === $today;
            $hasShifts = isset($calendarData['schedules'][$currentDate]);
            $shiftCount = $hasShifts ? $calendarData['schedules'][$currentDate] : 0;
        ?>
            <div class="calendar-day <?php echo $isToday ? 'today' : ''; ?>">
                <div class="date">
                    <?php echo $day; ?>
                </div>
                <?php if ($hasShifts): ?>
                    <div class="shift-count">
                        <?php echo $shiftCount; ?> shifts
                    </div>
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>