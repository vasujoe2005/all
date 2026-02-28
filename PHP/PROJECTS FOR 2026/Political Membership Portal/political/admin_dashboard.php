<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'config.php';

function generateMembershipId($conn) {
    do {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $id = $letters[rand(0, 25)] . $letters[rand(0, 25)] . $letters[rand(0, 25)] . $numbers[rand(0, 9)] . $numbers[rand(0, 9)] . $numbers[rand(0, 9)] . $letters[rand(0, 25)] . $letters[rand(0, 25)] . $numbers[rand(0, 9)] . $numbers[rand(0, 9)];
        $sql = "SELECT id FROM memberships WHERE membership_id='$id'";
        $result = $conn->query($sql);
    } while ($result->num_rows > 0);
    return $id;
}

// Handle approval/rejection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $membership_id = $_POST['membership_id'];
    $action = $_POST['action'];
    $role = isset($_POST['role']) ? $_POST['role'] : '';
    $assigned_district = isset($_POST['assigned_district']) ? $_POST['assigned_district'] : '';
    $assigned_constituency = isset($_POST['assigned_constituency']) ? $_POST['assigned_constituency'] : '';
    $assigned_city = isset($_POST['assigned_city']) ? $_POST['assigned_city'] : '';
    $assigned_union = isset($_POST['assigned_union']) ? $_POST['assigned_union'] : '';
    $assigned_town = isset($_POST['assigned_town']) ? $_POST['assigned_town'] : '';
    $assigned_village = isset($_POST['assigned_village']) ? $_POST['assigned_village'] : '';
    $assigned_ward = isset($_POST['assigned_ward']) ? $_POST['assigned_ward'] : '';
    $assigned_area = isset($_POST['assigned_area']) ? $_POST['assigned_area'] : '';
    $assigned_zone = isset($_POST['assigned_zone']) ? $_POST['assigned_zone'] : '';

    if ($action == 'approve') {
        $membership_id_generated = generateMembershipId($conn);
        $sql = "UPDATE memberships SET status='approved', verification_status='approved', verified_by='Admin', approval_date=CURDATE(), role='$role', membership_id='$membership_id_generated', assigned_district='$assigned_district', assigned_constituency='$assigned_constituency', assigned_city='$assigned_city', assigned_union='$assigned_union', assigned_town='$assigned_town', assigned_village='$assigned_village', assigned_ward='$assigned_ward', assigned_area='$assigned_area', assigned_zone='$assigned_zone' WHERE id='$membership_id'";
        $conn->query($sql);
    } elseif ($action == 'reject') {
        $sql = "UPDATE memberships SET status='rejected', verification_status='rejected', verified_by='Admin' WHERE id='$membership_id'";
        $conn->query($sql);
    } elseif ($action == 'update_role') {
        $sql = "UPDATE memberships SET role='$role', assigned_district='$assigned_district', assigned_constituency='$assigned_constituency', assigned_city='$assigned_city', assigned_union='$assigned_union', assigned_town='$assigned_town', assigned_village='$assigned_village', assigned_ward='$assigned_ward', assigned_area='$assigned_area', assigned_zone='$assigned_zone' WHERE id='$membership_id'";
        $conn->query($sql);
    }
}

// Fetch pending memberships for approval tab
$sql_pending = "SELECT m.*, u.username FROM memberships m JOIN users u ON m.user_id = u.id WHERE m.status='pending' ORDER BY m.id DESC";
$result_pending = $conn->query($sql_pending);
if (!$result_pending) {
    die("Query failed: " . $conn->error);
}

// Fetch approved memberships for members tab
$sql_approved = "SELECT m.*, u.username FROM memberships m JOIN users u ON m.user_id = u.id WHERE m.status='approved' ORDER BY m.role, m.id DESC";
$result_approved = $conn->query($sql_approved);
if (!$result_approved) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TVK Portal</title>
    <style>
/* Government Website Inspired Styles */

/* General Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f9fa;
    color: #212529;
    line-height: 1.6;
    font-size: 16px;
}

header {
    background-color: #1c5d99; /* Dark blue for government feel */
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.logo {
    display: flex;
    align-items: center;
}

.logo img {
    width: 60px;
    height: 60px;
    margin-right: 15px;
    border-radius: 4px;
}

.logo h1 {
    margin: 0;
    font-size: 1.5em;
    font-weight: 600;
}

.login-btn, .back-btn, .logout-btn {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.login-btn:hover, .back-btn:hover, .logout-btn:hover {
    background-color: #0056b3;
}

main {
    padding: 30px 20px;
    max-width: 1200px;
    margin: 0 auto;
    flex: 1;
}

footer {
    background-color: #343a40;
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 0.9em;
}

/* Typography */
h1, h2, h3, h4, h5, h6 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #1c5d99;
}

h1 { font-size: 2.5em; }
h2 { font-size: 2em; }
h3 { font-size: 1.75em; }
h4 { font-size: 1.5em; }
h5 { font-size: 1.25em; }
h6 { font-size: 1em; }

p {
    margin-bottom: 1rem;
}

/* Admin Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #dee2e6;
}

th {
    background-color: #1c5d99;
    color: white;
    font-weight: 600;
}

tr:nth-child(even) {
    background-color: #f8f9fa;
}

tr:hover {
    background-color: #e9ecef;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 30px;
    border-radius: 8px;
    width: 90%;
    max-width: 600px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover,
.close:focus {
    color: #000;
}

/* Button Styles */
button {
    background-color: #1c5d99;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #15406a;
}

/* Dashboard */
.tabs {
    display: flex;
    margin-bottom: 20px;
    border-bottom: 2px solid #dee2e6;
}

.tab {
    padding: 12px 24px;
    background-color: #f8f9fa;
    cursor: pointer;
    border-radius: 4px 4px 0 0;
    font-weight: 500;
    color: #6c757d;
    transition: all 0.3s ease;
    border: none;
}

.tab:hover {
    background-color: #e9ecef;
}

.tab.active {
    background-color: #1c5d99;
    color: white;
}

.tab-content {
    display: none;
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.tab-content.active {
    display: block;
}

.role-section {
    margin-bottom: 20px;
}

.role-section h4 {
    color: #333;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
}

/* Accessibility */
@media (max-width: 768px) {
    header {
        flex-direction: column;
        text-align: center;
    }

    .logo h1 {
        font-size: 1.2em;
        margin-top: 10px;
    }

    main {
        padding: 20px 10px;
    }
}

/* Focus styles for accessibility */
button:focus, a:focus, input:focus, select:focus, textarea:focus {
    outline: 2px solid #1c5d99;
    outline-offset: 2px;
}
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg" alt="TVK Logo">
            <h1 style="color: white;">POLITICAL MEMBERSHIP PORTAL</h1>

        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </header>
    <main>
        <h2>Admin Dashboard</h2>

        <div class="tabs">
            <button class="tab active" onclick="openTab('Approval')">Approval</button>
            <button class="tab" onclick="openTab('Members')">Members</button>
        </div>
        <div id="Approval" class="tab-content active">
            <h3>Pending Membership Applications</h3>
            <?php if ($result_pending->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Voter ID</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php while($row = $result_pending->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><?php echo $row['voter_id']; ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td>
                                <button onclick="openModal(<?php echo $row['id']; ?>)">Approve</button>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="membership_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="action" value="reject">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>No pending applications.</p>
            <?php endif; ?>
        </div>

        <div id="Members" class="tab-content">
            <h3>All Approved Members</h3>
            <?php
            $current_role = '';
            if ($result_approved->num_rows > 0):
                while($row = $result_approved->fetch_assoc()):
                    if ($current_role != $row['role']):
                        if ($current_role != '') echo '</table></div>';
                        $current_role = $row['role'];
                        echo '<div class="role-section"><h4>' . htmlspecialchars($row['role']) . '</h4><table>';
                        echo '<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Voter ID</th><th>Membership ID</th><th>Actions</th></tr>';
                    endif;
                    ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><?php echo $row['voter_id']; ?></td>
                            <td><?php echo $row['membership_id']; ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="membership_id" value="<?php echo $row['id']; ?>">
                                    <select name="role" id="role_<?php echo $row['id']; ?>" onchange="showFields(<?php echo $row['id']; ?>)">
                                        <option value="">Select Role</option>
                                        <option value="தலைவர்" <?php if ($row['role'] == 'தலைவர்') echo 'selected'; ?>>தலைவர் (President)</option>
                                        <option value="பொதுச்செயலாளர்" <?php if ($row['role'] == 'பொதுச்செயலாளர்') echo 'selected'; ?>>பொதுச்செயலாளர் (General Secretary)</option>
                                        <option value="துணைப் பொதுச்செயலாளர்" <?php if ($row['role'] == 'துணைப் பொதுச்செயலாளர்') echo 'selected'; ?>>துணைப் பொதுச்செயலாளர் (Deputy General Secretary)</option>
                                        <option value="பொருளாளர்" <?php if ($row['role'] == 'பொருளாளர்') echo 'selected'; ?>>பொருளாளர் (Treasurer)</option>
                                        <option value="செயலாளர்" <?php if ($row['role'] == 'செயலாளர்') echo 'selected'; ?>>செயலாளர் (Secretary)</option>
                                        <option value="துணை செயலாளர்" <?php if ($row['role'] == 'துணை செயலாளர்') echo 'selected'; ?>>துணை செயலாளர் (Deputy Secretary)</option>
                                        <option value="ஊடக பேச்சாளர்" <?php if ($row['role'] == 'ஊடக பேச்சாளர்') echo 'selected'; ?>>ஊடக பேச்சாளர் (Spokesperson)</option>
                                        <option value="அமைப்பாளர்" <?php if ($row['role'] == 'அமைப்பாளர்') echo 'selected'; ?>>அமைப்பாளர் (Organiser)</option>
                                        <option value="நிர்வாகி" <?php if ($row['role'] == 'நிர்வாகி') echo 'selected'; ?>>நிர்வாகி (Administrator)</option>
                                        <option value="அலுவலக செயலாளர்" <?php if ($row['role'] == 'அலுவலக செயலாளர்') echo 'selected'; ?>>அலுவலக செயலாளர் (Office Secretary)</option>
                                        <option value="உறுப்பினர்" <?php if ($row['role'] == 'உறுப்பினர்') echo 'selected'; ?>>உறுப்பினர் (Member)</option>
                                        <option value="இளைஞர் அணி தலைவர்" <?php if ($row['role'] == 'இளைஞர் அணி தலைவர்') echo 'selected'; ?>>இளைஞர் அணி தலைவர் (Youth Wing Leader)</option>
                                        <option value="பெண்கள் அணி தலைவி" <?php if ($row['role'] == 'பெண்கள் அணி தலைவி') echo 'selected'; ?>>பெண்கள் அணி தலைவி (Women Wing Leader)</option>
                                        <option value="மாணவர் அணி தலைவர்" <?php if ($row['role'] == 'மாணவர் அணி தலைவர்') echo 'selected'; ?>>மாணவர் அணி தலைவர் (Students Wing Leader)</option>
                                        <option value="தொழிலாளர் அணி தலைவர்" <?php if ($row['role'] == 'தொழிலாளர் அணி தலைவர்') echo 'selected'; ?>>தொழிலாளர் அணி தலைவர் (Labour Wing Leader)</option>
                                        <option value="விவசாய அணி தலைவர்" <?php if ($row['role'] == 'விவசாய அணி தலைவர்') echo 'selected'; ?>>விவசாய அணி தலைவர் (Farmers Wing Leader)</option>
                                        <option value="மாவட்டச் செயலாளர்" <?php if ($row['role'] == 'மாவட்டச் செயலாளர்') echo 'selected'; ?>>மாவட்டச் செயலாளர் (District Secretary)</option>
                                        <option value="இணை மாவட்டச் செயலாளர்" <?php if ($row['role'] == 'இணை மாவட்டச் செயலாளர்') echo 'selected'; ?>>இணை மாவட்டச் செயலாளர் (Joint District Secretary)</option>
                                        <option value="தொகுதி செயலாளர்" <?php if ($row['role'] == 'தொகுதி செயலாளர்') echo 'selected'; ?>>தொகுதி செயலாளர் (Constituency Secretary)</option>
                                        <option value="நகரச் செயலாளர்" <?php if ($row['role'] == 'நகரச் செயலாளர்') echo 'selected'; ?>>நகரச் செயலாளர் (City/Municipality Secretary)</option>
                                        <option value="ஒன்றியம் செயலாளர்" <?php if ($row['role'] == 'ஒன்றியம் செயலாளர்') echo 'selected'; ?>>ஒன்றியம் செயலாளர் (Union Secretary)</option>
                                        <option value="பேரூராட்சி செயலாளர்" <?php if ($row['role'] == 'பேரூராட்சி செயலாளர்') echo 'selected'; ?>>பேரூராட்சி செயலாளர் (Town Panchayat Secretary)</option>
                                        <option value="ஊராட்சி செயலாளர்" <?php if ($row['role'] == 'ஊராட்சி செயலாளர்') echo 'selected'; ?>>ஊராட்சி செயலாளர் (Village Panchayat Secretary)</option>
                                        <option value="வார்டு செயலாளர்" <?php if ($row['role'] == 'வார்டு செயலாளர்') echo 'selected'; ?>>வார்டு செயலாளர் (Ward Secretary)</option>
                                        <option value="பிரிவு செயலாளர்" <?php if ($row['role'] == 'பிரிவு செயலாளர்') echo 'selected'; ?>>பிரிவு செயலாளர் (Branch/Area Secretary)</option>
                                        <option value="பகுதி செயலாளர்" <?php if ($row['role'] == 'பகுதி செயலாளர்') echo 'selected'; ?>>பகுதி செயலாளர் (Zone/Area Secretary)</option>
                                    </select>
                                    <div id="fields_<?php echo $row['id']; ?>" style="display:none;">
                                        <input type="text" name="assigned_district" placeholder="District" value="<?php echo $row['assigned_district']; ?>" style="display:none;">
                                        <input type="text" name="assigned_constituency" placeholder="Assembly Constituency" value="<?php echo $row['assigned_constituency']; ?>" style="display:none;">
                                        <input type="text" name="assigned_city" placeholder="City/Municipality" value="<?php echo $row['assigned_city']; ?>" style="display:none;">
                                        <input type="text" name="assigned_union" placeholder="Panchayat Union" value="<?php echo $row['assigned_union']; ?>" style="display:none;">
                                        <input type="text" name="assigned_town" placeholder="Town Panchayat" value="<?php echo $row['assigned_town']; ?>" style="display:none;">
                                        <input type="text" name="assigned_village" placeholder="Village Panchayat" value="<?php echo $row['assigned_village']; ?>" style="display:none;">
                                        <input type="text" name="assigned_ward" placeholder="Ward" value="<?php echo $row['assigned_ward']; ?>" style="display:none;">
                                        <input type="text" name="assigned_area" placeholder="Area/Branch" value="<?php echo $row['assigned_area']; ?>" style="display:none;">
                                        <input type="text" name="assigned_zone" placeholder="Zone" value="<?php echo $row['assigned_zone']; ?>" style="display:none;">
                                    </div>
                                    <button type="submit" name="action" value="update_role">Update Role</button>
                                </form>
                            </td>
                        </tr>
                    <?php
                    endwhile;
                    echo '</table></div>';
                else:
                    echo '<p>No approved members.</p>';
                endif;
            ?>
        </div>

        <!-- Modal for Approval -->
        <div id="approvalModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h3>Approve Membership Application</h3>
                <form id="approvalForm" method="post">
                    <input type="hidden" name="membership_id" id="modal_membership_id">
                    <input type="hidden" name="action" value="approve">
                    <label for="modal_role">Select Role:</label>
                    <select name="role" id="modal_role" onchange="showModalFields()" required>
                        <option value="">Select Role</option>
                        <option value="தலைவர்">தலைவர் (President)</option>
                        <option value="பொதுச்செயலாளர்">பொதுச்செயலாளர் (General Secretary)</option>
                        <option value="துணைப் பொதுச்செயலாளர்">துணைப் பொதுச்செயலாளர் (Deputy General Secretary)</option>
                        <option value="பொருளாளர்">பொருளாளர் (Treasurer)</option>
                        <option value="செயலாளர்">செயலாளர் (Secretary)</option>
                        <option value="துணை செயலாளர்">துணை செயலாளர் (Deputy Secretary)</option>
                        <option value="ஊடக பேச்சாளர்">ஊடக பேச்சாளர் (Spokesperson)</option>
                        <option value="அமைப்பாளர்">அமைப்பாளர் (Organiser)</option>
                        <option value="நிர்வாகி">நிர்வாகி (Administrator)</option>
                        <option value="அலுவலக செயலாளர்">அலுவலக செயலாளர் (Office Secretary)</option>
                        <option value="உறுப்பினர்">உறுப்பினர் (Member)</option>
                        <option value="இளைஞர் அணி தலைவர்">இளைஞர் அணி தலைவர் (Youth Wing Leader)</option>
                        <option value="பெண்கள் அணி தலைவி">பெண்கள் அணி தலைவி (Women Wing Leader)</option>
                        <option value="மாணவர் அணி தலைவர்">மாணவர் அணி தலைவர் (Students Wing Leader)</option>
                        <option value="தொழிலாளர் அணி தலைவர்">தொழிலாளர் அணி தலைவர் (Labour Wing Leader)</option>
                        <option value="விவசாய அணி தலைவர்">விவசாய அணி தலைவர் (Farmers Wing Leader)</option>
                        <option value="மாவட்டச் செயலாளர்">மாவட்டச் செயலாளர் (District Secretary)</option>
                        <option value="இணை மாவட்டச் செயலாளர்">இணை மாவட்டச் செயலாளர் (Joint District Secretary)</option>
                        <option value="தொகுதி செயலாளர்">தொகுதி செயலாளர் (Constituency Secretary)</option>
                        <option value="நகரச் செயலாளர்">நகரச் செயலாளர் (City/Municipality Secretary)</option>
                        <option value="ஒன்றியம் செயலாளர்">ஒன்றியம் செயலாளர் (Union Secretary)</option>
                        <option value="பேரூராட்சி செயலாளர்">பேரூராட்சி செயலாளர் (Town Panchayat Secretary)</option>
                        <option value="ஊராட்சி செயலாளர்">ஊராட்சி செயலாளர் (Village Panchayat Secretary)</option>
                        <option value="வார்டு செயலாளர்">வார்டு செயலாளர் (Ward Secretary)</option>
                        <option value="பிரிவு செயலாளர்">பிரிவு செயலாளர் (Branch/Area Secretary)</option>
                        <option value="பகுதி செயலாளர்">பகுதி செயலாளர் (Zone/Area Secretary)</option>
                    </select>
                    <div id="modal_fields" style="display:none;">
                        <input type="text" name="assigned_district" placeholder="District" style="display:none;">
                        <input type="text" name="assigned_constituency" placeholder="Assembly Constituency" style="display:none;">
                        <input type="text" name="assigned_city" placeholder="City/Municipality" style="display:none;">
                        <input type="text" name="assigned_union" placeholder="Panchayat Union" style="display:none;">
                        <input type="text" name="assigned_town" placeholder="Town Panchayat" style="display:none;">
                        <input type="text" name="assigned_village" placeholder="Village Panchayat" style="display:none;">
                        <input type="text" name="assigned_ward" placeholder="Ward" style="display:none;">
                        <input type="text" name="assigned_area" placeholder="Area/Branch" style="display:none;">
                        <input type="text" name="assigned_zone" placeholder="Zone" style="display:none;">
                    </div>
                    <button type="submit">Approve</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function openTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => content.classList.remove('active'));

            // Remove active class from all tabs
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => tab.classList.remove('active'));

            // Show the selected tab content
            document.getElementById(tabName).classList.add('active');

            // Add active class to the clicked tab
            event.target.classList.add('active');
        }
        function showFields(id) {
            var role = document.getElementById('role_' + id).value;
            var fieldsDiv = document.getElementById('fields_' + id);
            var inputs = fieldsDiv.querySelectorAll('input');
            inputs.forEach(function(input) {
                input.style.display = 'none';
            });
            if (role === 'மாவட்டச் செயலாளர்' || role === 'இணை மாவட்டச் செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_district"]').style.display = 'inline';
            } else if (role === 'தொகுதி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_constituency"]').style.display = 'inline';
            } else if (role === 'நகரச் செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_city"]').style.display = 'inline';
            } else if (role === 'ஒன்றியம் செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_union"]').style.display = 'inline';
            } else if (role === 'பேரூராட்சி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_town"]').style.display = 'inline';
            } else if (role === 'ஊராட்சி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_village"]').style.display = 'inline';
            } else if (role === 'வார்டு செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_ward"]').style.display = 'inline';
            } else if (role === 'பிரிவு செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_area"]').style.display = 'inline';
            } else if (role === 'பகுதி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_zone"]').style.display = 'inline';
            }
            if (role) {
                fieldsDiv.style.display = 'block';
            } else {
                fieldsDiv.style.display = 'none';
            }
        }

        function openModal(id) {
            document.getElementById('modal_membership_id').value = id;
            document.getElementById('approvalModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('approvalModal').style.display = 'none';
        }

        function showModalFields() {
            var role = document.getElementById('modal_role').value;
            var fieldsDiv = document.getElementById('modal_fields');
            var inputs = fieldsDiv.querySelectorAll('input');
            inputs.forEach(function(input) {
                input.style.display = 'none';
            });
            if (role === 'மாவட்டச் செயலாளர்' || role === 'இணை மாவட்டச் செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_district"]').style.display = 'inline';
            } else if (role === 'தொகுதி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_constituency"]').style.display = 'inline';
            } else if (role === 'நகரச் செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_city"]').style.display = 'inline';
            } else if (role === 'ஒன்றியம் செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_union"]').style.display = 'inline';
            } else if (role === 'பேரூராட்சி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_town"]').style.display = 'inline';
            } else if (role === 'ஊராட்சி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_village"]').style.display = 'inline';
            } else if (role === 'வார்டு செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_ward"]').style.display = 'inline';
            } else if (role === 'பிரிவு செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_area"]').style.display = 'inline';
            } else if (role === 'பகுதி செயலாளர்') {
                fieldsDiv.querySelector('input[name="assigned_zone"]').style.display = 'inline';
            }
            if (role) {
                fieldsDiv.style.display = 'block';
            } else {
                fieldsDiv.style.display = 'none';
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('approvalModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
