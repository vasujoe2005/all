<?php
session_start();
require_once '../config.php';
require_once '../database.php';

if (isset($_POST['add_subject'])) {
    $name = $_POST['name'];
    $code = $_POST['code'];
    $dept_id = $_POST['dept_id'];
    $sem_id = $_POST['sem_id'];
    $limit = $_POST['lectures_per_week'];
    
    mysqli_query($conn, "INSERT INTO subjects (name, code, department_id, semester_id, lectures_per_week) VALUES ('$name', '$code', '$dept_id', '$sem_id', '$limit')");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM subjects WHERE id = $id");
    header("Location: subjects.php");
}

include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <h2 class="mb-4 fw-bold">Manage Subjects</h2>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Add Subject</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Subject Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject Code</label>
                                <input type="text" name="code" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lectures / Week</label>
                                <input type="number" name="lectures_per_week" class="form-control" required value="4" min="1" max="10">
                                <div class="form-text text-muted">Target number of sessions per week.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <select name="dept_id" class="form-control" required>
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
                                <label class="form-label">Semester</label>
                                <select name="sem_id" class="form-control" required>
                                    <option value="">Select Semester</option>
                                    <?php
                                    $s_res = mysqli_query($conn, "SELECT * FROM semesters");
                                    while ($s = mysqli_fetch_assoc($s_res)) {
                                        echo "<option value='{$s['id']}'>{$s['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" name="add_subject" class="btn btn-primary w-100">Add Subject</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Subjects List</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>Load/Week</th>
                                        <th>Dept & Sem</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $res = mysqli_query($conn, "SELECT s.*, d.name as dname, sem.name as semname FROM subjects s 
                                                              JOIN departments d ON s.department_id = d.id 
                                                              JOIN semesters sem ON s.semester_id = sem.id");
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<tr>
                                            <td>{$row['code']}</td>
                                            <td>{$row['name']}</td>
                                            <td>{$row['lectures_per_week']}</td>
                                            <td>{$row['dname']} - {$row['semname']}</td>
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
</div>
<?php include '../includes/footer.php'; ?>
