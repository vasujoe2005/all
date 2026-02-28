<?php
session_start();
require_once '../config.php';
require_once '../database.php';

if (isset($_POST['add_room'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    mysqli_query($conn, "INSERT INTO classrooms (name, type) VALUES ('$name', '$type')");
}

include '../includes/header.php';
?>
<div class="d-flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content w-100">
        <div class="container-fluid">
            <h2 class="mb-4 fw-bold">Manage Classrooms</h2>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Add Room</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Room No/Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-control">
                                    <option value="Classroom">Classroom</option>
                                    <option value="Lab">Lab</option>
                                </select>
                            </div>
                            <button type="submit" name="add_room" class="btn btn-primary w-100">Add Room</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="glass-card p-4">
                        <h5 class="mb-3">Rooms List</h5>
                        <table class="table text-white">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = mysqli_query($conn, "SELECT * FROM classrooms");
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo "<tr>
                                        <td>{$row['id']}</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['type']}</td>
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
