<?php
session_start();
require_once '../config.php';
require_once '../database.php';

if (isset($_POST['allocate'])) {
    $subject_id = $_POST['subject_id'];
    $staff_id = $_POST['staff_id'];
    
    // Check if already allocated
    $check = mysqli_query($conn, "SELECT * FROM subject_staff WHERE subject_id='$subject_id' AND staff_id='$staff_id'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO subject_staff (subject_id, staff_id) VALUES ('$subject_id', '$staff_id')");
    }
}

include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <h2 class="mb-4 fw-bold">Job Allocation (Subject-Staff)</h2>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Assign Subject to Staff</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <select id="dept_select" class="form-control" onchange="loadSubjects()">
                                    <option value="">Select Department</option>
                                    <?php
                                    $d_res = mysqli_query($conn, "SELECT * FROM departments");
                                    while ($d = mysqli_fetch_assoc($d_res)) {
                                        echo "<option value='{$d['id']}'>{$d['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <select name="subject_id" id="subject_select" class="form-control" required>
                                    <option value="">Select Department First</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Staff</label>
                                <select name="staff_id" class="form-control" required>
                                    <option value="">Select Staff</option>
                                    <?php
                                    $st_res = mysqli_query($conn, "SELECT * FROM staffs WHERE designation != 'Admin'");
                                    while ($st = mysqli_fetch_assoc($st_res)) {
                                        echo "<option value='{$st['id']}'>{$st['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" name="allocate" class="btn btn-primary w-100">Assign</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Allocations</h5>
                        <table class="table text-white">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Staff</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = mysqli_query($conn, "SELECT ss.id, s.name as sub, s.code, st.name as staff 
                                                          FROM subject_staff ss 
                                                          JOIN subjects s ON ss.subject_id = s.id 
                                                          JOIN staffs st ON ss.staff_id = st.id");
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo "<tr>
                                        <td>{$row['sub']} ({$row['code']})</td>
                                        <td>{$row['staff']}</td>
                                        <td><a href='?delete={$row['id']}' class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></a></td>
                                    </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadSubjects() {
    var dept_id = $('#dept_select').val();
    $.ajax({
        url: '<?php echo BASE_URL; ?>ajax.php',
        type: 'POST',
        data: {action: 'get_subjects_by_dept', dept_id: dept_id},
        success: function(response) {
            $('#subject_select').html(response);
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
