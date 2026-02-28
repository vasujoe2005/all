<?php
session_start();
require_once '../config.php';
require_once '../database.php';

if (isset($_POST['add_dept'])) {
    $name = $_POST['name'];
    mysqli_query($conn, "INSERT INTO departments (name) VALUES ('$name')");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM departments WHERE id = $id");
    header("Location: departments.php");
}

include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <h2 class="mb-4 fw-bold">Manage Departments</h2>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Add Department</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Department Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <button type="submit" name="add_dept" class="btn btn-primary w-100">Add Department</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Departments List</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM departments");
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo "<tr>
                                        <td>{$row['id']}</td>
                                        <td>{$row['name']}</td>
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
