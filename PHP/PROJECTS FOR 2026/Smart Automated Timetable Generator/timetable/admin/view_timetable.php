<?php
session_start();
require_once '../config.php';
require_once '../database.php';
include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">View Timetable</h2>
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="viewmode" id="v_class" autocomplete="off" checked onclick="toggleMode('class')">
                    <label class="btn btn-outline-primary" for="v_class">Class Wise</label>

                    <input type="radio" class="btn-check" name="viewmode" id="v_staff" autocomplete="off" onclick="toggleMode('staff')">
                    <label class="btn btn-outline-primary" for="v_staff">Staff Wise</label>
                </div>
            </div>
            
            <div class="glass-card p-4 mb-4">
                <div class="row g-3" id="class_filters">
                    <div class="col-md-4">
                        <select id="dept_id" class="form-control">
                            <option value="">Select Department</option>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM departments");
                            while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select id="sem_id" class="form-control">
                            <option value="">Select Semester</option>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM semesters");
                            while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary w-100" onclick="loadTimetable()">Load Timetable</button>
                    </div>
                </div>

                <div class="row g-3 d-none" id="staff_filters">
                    <div class="col-md-8">
                        <select id="staff_id" class="form-control">
                            <option value="">Select Staff Member</option>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM staffs WHERE designation != 'Admin'");
                            while ($row = mysqli_fetch_assoc($res)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary w-100" onclick="loadTimetable()">Load Schedule</button>
                    </div>
                </div>
            </div>

            <div id="timetable_view"></div>
        </div>
    </div>
</div>

<script>
let currentMode = 'class';

function toggleMode(mode) {
    currentMode = mode;
    if(mode === 'class') {
        $('#class_filters').removeClass('d-none');
        $('#staff_filters').addClass('d-none');
    } else {
        $('#class_filters').addClass('d-none');
        $('#staff_filters').removeClass('d-none');
    }
    $('#timetable_view').html('');
}

function loadTimetable() {
    let data = {
        action: 'get_timetable', 
        mode: currentMode
    };

    if(currentMode === 'class') {
        data.dept_id = $('#dept_id').val();
        data.sem_id = $('#sem_id').val();
        if(!data.dept_id || !data.sem_id) {
            alert("Please select Department and Semester");
            return;
        }
    } else {
        data.staff_id = $('#staff_id').val();
        if(!data.staff_id) {
            alert("Please select Staff");
            return;
        }
    }

    $.ajax({
        url: '<?php echo BASE_URL; ?>ajax.php',
        type: 'POST',
        data: data,
        success: function(response) {
            $('#timetable_view').html(response);
        }
    });
}
</script>
<?php include '../includes/footer.php'; ?>
