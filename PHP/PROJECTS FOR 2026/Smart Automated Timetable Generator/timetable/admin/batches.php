<?php
session_start();
require_once '../config.php';
require_once '../database.php';

if (isset($_POST['add_batch'])) {
    $name = $_POST['name'];
    $sem_id = $_POST['sem_id'];
    mysqli_query($conn, "INSERT INTO batches (name, semester_id) VALUES ('$name', '$sem_id')");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM batches WHERE id = $id");
    header("Location: batches.php");
}

include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <h2 class="mb-4 fw-bold">Manage Batches</h2>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Add Batch</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Batch Name</label>
                                <input type="text" name="name" class="form-control" required>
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
                            <button type="submit" name="add_batch" class="btn btn-primary w-100">Add Batch</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Batches List</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Batch</th>
                                    <th>Semester</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = mysqli_query($conn, "SELECT b.*, s.name as sname FROM batches b JOIN semesters s ON b.semester_id = s.id");
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo "<tr>
                                        <td>{$row['name']}</td>
                                        <td>{$row['sname']}</td>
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
<?php include '../includes/footer.php'; ?>
