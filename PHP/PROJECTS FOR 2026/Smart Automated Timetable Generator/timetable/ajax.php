<?php
require_once 'database.php';

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'get_subjects':
            $dept_id = $_POST['dept_id'];
            $sem_id = $_POST['sem_id'];
            $sql = "SELECT * FROM subjects WHERE department_id = '$dept_id' AND semester_id = '$sem_id'";
            $result = mysqli_query($conn, $sql);
            echo '<option value="">Select Subject</option>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<option value="' . $row['id'] . '">' . $row['name'] . ' (' . $row['code'] . ')</option>';
            }
            break;

        case 'get_batches':
            $sem_id = $_POST['sem_id'];
            $sql = "SELECT * FROM batches WHERE semester_id = '$sem_id'";
            $result = mysqli_query($conn, $sql);
            echo '<option value="">Select Batch</option>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
            }
            break;
            
        case 'get_subjects_by_dept':
             $dept_id = $_POST['dept_id'];
             $sql = "SELECT * FROM subjects WHERE department_id = '$dept_id'";
             $result = mysqli_query($conn, $sql);
             echo '<option value="">Select Subject</option>';
             while ($row = mysqli_fetch_assoc($result)) {
                 echo '<option value="' . $row['id'] . '">' . $row['name'] . ' (' . $row['code'] . ')</option>';
             }
             break;

        case 'get_staff_by_subject':
            $subject_id = $_POST['subject_id'];
            $sql = "SELECT st.id, st.name FROM subject_staff ss 
                    JOIN staffs st ON ss.staff_id = st.id 
                    WHERE ss.subject_id = '$subject_id'";
            $result = mysqli_query($conn, $sql);
            echo '<option value="">Select Staff</option>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
            }
            break;

        case 'get_timetable':
            $mode = isset($_POST['mode']) ? $_POST['mode'] : 'class';
            
            $where = "";
            if ($mode == 'class') {
                $dept_id = $_POST['dept_id'];
                $sem_id = $_POST['sem_id'];
                $where = "t.department_id = '$dept_id' AND t.semester_id = '$sem_id'";
            } else {
                $staff_id = $_POST['staff_id'];
                $where = "t.staff_id = '$staff_id'";
            }

            // ORDER BY id ensures Monday comes first (IDs were reset)
            $days_res = mysqli_query($conn, "SELECT * FROM days ORDER BY id ASC");
            $days = [];
            while ($d = mysqli_fetch_assoc($days_res)) $days[] = $d;

            // Select category too
            $slots_res = mysqli_query($conn, "SELECT * FROM timeslots ORDER BY start_time");
            $slots = [];
            while ($s = mysqli_fetch_assoc($slots_res)) $slots[] = $s;

            $sql = "SELECT t.*, s.name as subject_name, st.name as staff_name, r.name as room_name, d.name as day_name, ts.time_range, b.name as batch_name 
                    FROM timetable t
                    JOIN subjects s ON t.subject_id = s.id
                    JOIN staffs st ON t.staff_id = st.id
                    JOIN classrooms r ON t.classroom_id = r.id
                    JOIN days d ON t.day_id = d.id
                    JOIN timeslots ts ON t.timeslot_id = ts.id
                    LEFT JOIN batches b ON t.batch_id = b.id
                    WHERE $where";
            
            $tt_res = mysqli_query($conn, $sql);
            $tt_data = [];
            while ($row = mysqli_fetch_assoc($tt_res)) {
                $tt_data[$row['timeslot_id']][$row['day_id']][] = $row;
            }

            echo '<div class="table-responsive border-0 shadow-sm">'; 
            echo '<table class="table table-bordered text-dark mb-0">';
            echo '<thead><tr><th class="text-dark bg-light text-center align-middle" width="120">Time</th>';
            
            // Days on TOP
            foreach ($days as $day) {
                echo '<th class="text-dark bg-light text-center" style="font-size: 1.1em;">' . $day['name'] . '</th>';
            }
            echo '</tr></thead><tbody>';

            foreach ($slots as $slot) {
                // If it's a break
                if (isset($slot['category']) && $slot['category'] == 'Break') {
                    echo '<tr>';
                    echo '<td class="text-dark fw-bold bg-light text-center align-middle" style="white-space:nowrap;">' . $slot['time_range'] . '</td>';
                    echo '<td colspan="' . count($days) . '" class="bg-secondary bg-opacity-10 text-center text-dark fw-bold letter-spacing-2 align-middle" style="letter-spacing: 2px;">BREAK / LUNCH</td>';
                    echo '</tr>';
                } else {
                    echo '<tr>';
                    echo '<td class="text-dark fw-bold bg-transparent align-middle small text-center" style="white-space:nowrap;">' . $slot['time_range'] . '</td>';
                    foreach ($days as $day) {
                        echo '<td class="bg-transparent align-top">';
                        if (isset($tt_data[$slot['id']][$day['id']])) {
                            $entries = $tt_data[$slot['id']][$day['id']];
                            foreach($entries as $entry) {
                                $batch_lbl = $entry['batch_name'] ? " <span class='badge bg-dark text-white'>{$entry['batch_name']}</span>" : "";
                                
                                echo '<div class="p-2 mb-1 rounded bg-light border hover-effect shadow-sm">';
                                echo '<div class="fw-bold small text-dark" title="'.$entry['subject_name'].'">' . $entry['subject_name'] . $batch_lbl . '</div>';
                                if ($mode == 'class') {
                                    echo '<div class="small text-muted text-truncate">' . $entry['staff_name'] . '</div>';
                                }
                                echo '<div class="small text-muted">' . $entry['room_name'] . '</div>';
                                echo '</div>';
                            }
                        }
                        echo '</td>';
                    }
                    echo '</tr>';
                }
            }

            echo '</tbody></table></div>';
            break;
    }
}
?>
