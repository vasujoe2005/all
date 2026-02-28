<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect all form data
    $full_name = $_POST['full_name'];
    $father_name = $_POST['father_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $blood_group = $_POST['blood_group'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $alt_phone = $_POST['alt_phone'];
    $address = $_POST['address'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $assembly_constituency = $_POST['assembly_constituency'];
    $parliament_constituency = $_POST['parliament_constituency'];
    $pincode = $_POST['pincode'];
    $ward = $_POST['ward'];
    $voter_id = $_POST['voter_id'];
    $aadhaar = $_POST['aadhaar'];
    $marital_status = $_POST['marital_status'];
    $occupation = $_POST['occupation'];
    $income_range = $_POST['income_range'];
    $education = $_POST['education'];
    $category = $_POST['category'];
    $membership_type = $_POST['membership_type'];
    $party_wings = implode(',', $_POST['party_wings'] ?? []);
    $interests = implode(',', $_POST['interests'] ?? []);
    $booth_number = $_POST['booth_number'];
    $polling_station = $_POST['polling_station'];
    $declaration = isset($_POST['declaration']) ? 1 : 0;

    // Insert into memberships table
    $sql = "INSERT INTO memberships (user_id, full_name, father_name, gender, dob, blood_group, mobile, email, alt_phone, address, state, district, assembly_constituency, parliament_constituency, pincode, ward, voter_id, aadhaar, marital_status, occupation, income_range, education, category, membership_type, party_wings, interests, booth_number, polling_station, declaration, status) VALUES ('$user_id', '$full_name', '$father_name', '$gender', '$dob', '$blood_group', '$mobile', '$email', '$alt_phone', '$address', '$state', '$district', '$assembly_constituency', '$parliament_constituency', '$pincode', '$ward', '$voter_id', '$aadhaar', '$marital_status', '$occupation', '$income_range', '$education', '$category', '$membership_type', '$party_wings', '$interests', '$booth_number', '$polling_station', '$declaration', 'pending')";

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Membership - TVK Portal</title>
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

nav {
    display: flex;
    align-items: center;
    gap: 20px;
}

.nav-link {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 10px 15px;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.nav-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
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

/* Home Page */
.hero {
    background-color: white;
    padding: 40px 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    text-align: center;
}

.hero h2 {
    color: #1c5d99;
    margin-bottom: 20px;
}

.hero p {
    font-size: 1.1em;
    color: #6c757d;
}

.news-carousel {
    margin-top: 40px;
}

.carousel {
    display: flex;
    overflow-x: auto;
    gap: 20px;
    padding-bottom: 10px;
}

.news-item {
    min-width: 320px;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-left: 4px solid #1c5d99;
}

.news-item img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 4px;
    margin-bottom: 15px;
}

.news-item h4 {
    color: #1c5d99;
    margin-bottom: 10px;
}

.news-item a {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
}

.news-item a:hover {
    text-decoration: underline;
}

/* Forms */
form {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 0 auto;
    border-top: 4px solid #1c5d99;
}

/* Login and Signup Pages */
.auth-page {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 70vh;
    padding: 20px;
}

.auth-page form {
    width: 100%;
    max-width: 500px;
    padding: 40px;
    box-sizing: border-box;
}

.auth-page h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #1c5d99;
    font-size: 1.8em;
}

.auth-page input, .auth-page select, .auth-page textarea {
    margin-bottom: 20px;
    padding: 12px;
    border: 2px solid #dee2e6;
    border-radius: 4px;
    font-size: 16px;
    width: 100%;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
}

.auth-page input:focus, .auth-page select:focus, .auth-page textarea:focus {
    outline: none;
    border-color: #1c5d99;
}

.auth-page button {
    background-color: #1c5d99;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    width: 100%;
    transition: background-color 0.3s ease;
}

.auth-page button:hover {
    background-color: #15406a;
}

.auth-page p {
    text-align: center;
    margin-top: 20px;
    font-size: 0.9em;
}

.auth-page a {
    color: #007bff;
    text-decoration: none;
}

.auth-page a:hover {
    text-decoration: underline;
}

fieldset {
    border: 2px solid #dee2e6;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 4px;
}

legend {
    font-weight: 600;
    color: #1c5d99;
    padding: 0 10px;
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

/* Membership Card */
.card {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
    border-top: 4px solid #1c5d99;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #dee2e6;
}

.vijay-photo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 3px solid #1c5d99;
}

.tvk-title {
    color: #dc3545;
    font-size: 1.5em;
    font-weight: bold;
    flex: 1;
    text-align: center;
}

.tvk-logo {
    width: 80px;
    height: 80px;
    border-radius: 4px;
}

.card-info {
    display: flex;
    justify-content: space-between;
    text-align: left;
    font-size: 0.9em;
}

.left-column, .right-column {
    flex: 1;
    padding: 0 15px;
}

.card-info p {
    margin-bottom: 8px;
    padding: 5px 0;
}

.card-info strong {
    color: #1c5d99;
}

/* News List */
.news-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
}

.news-list .news-item {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-left: 4px solid #1c5d99;
}

/* Features Section */
.features {
    margin-top: 40px;
    text-align: center;
}

.feature-boxes {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.feature-box {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    border-top: 4px solid #1c5d99;
}

.feature-box h4 {
    color: #1c5d99;
    margin-bottom: 15px;
}

.feature-btn {
    display: inline-block;
    background-color: #28a745;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 500;
    transition: background-color 0.3s ease;
    margin-top: 15px;
}

.feature-btn:hover {
    background-color: #218838;
}

.hero-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

.feature-btn.secondary {
    background-color: #6c757d;
}

.feature-btn.secondary:hover {
    background-color: #5a6268;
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

/* Form specific styles for apply_membership */
.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    flex: 1;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #1c5d99;
}

.form-group input, .form-group select, .form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
    box-sizing: border-box;
}

.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color: #1c5d99;
    outline: none;
}

.checkbox-group {
    display: flex;
}

.checkbox-group label {
    display: flex;
    align-items: flex-start;
    margin-bottom: 10px;
    font-weight: normal;
}



.checkbox-label {
    display: flex;
    align-items: flex-start;
    font-weight: normal;
}

.checkbox-label input[type="checkbox"] {
    margin-right: 10px;
    margin-top: 2px;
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

    .carousel {
        flex-direction: column;
    }

    .news-item {
        min-width: auto;
    }

    .feature-boxes {
        grid-template-columns: 1fr;
    }

    .card-info {
        flex-direction: column;
    }

    .tabs {
        flex-direction: column;
    }

    .form-row {
        flex-direction: column;
        gap: 0;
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
        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
    </header>
    <main>
        <form action="apply_membership.php" method="post" enctype="multipart/form-data">
            <h2>Apply for Membership</h2>
            <!-- Personal Information -->
            <fieldset>
                <legend>Personal Information</legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label for="father_name">Father's / Husband's Name *</label>
                        <input type="text" id="father_name" name="father_name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="blood_group">Blood Group</label>
                    <input type="text" id="blood_group" name="blood_group" placeholder="e.g., O+, A-, etc.">
                </div>
            </fieldset>
            <!-- Contact Details -->
            <fieldset>
                <legend>Contact Details</legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="mobile">Mobile Number *</label>
                        <input type="tel" id="mobile" name="mobile" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email ID *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="alt_phone">Alternate Phone Number</label>
                    <input type="tel" id="alt_phone" name="alt_phone">
                </div>
            </fieldset>
            <!-- Address Details -->
            <fieldset>
                <legend>Address Details</legend>
                <div class="form-group">
                    <label for="address">Full Residential Address *</label>
                    <textarea id="address" name="address" required></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="state">State *</label>
                        <input type="text" id="state" name="state" required>
                    </div>
                    <div class="form-group">
                        <label for="district">District *</label>
                        <input type="text" id="district" name="district" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="assembly_constituency">Assembly Constituency *</label>
                        <input type="text" id="assembly_constituency" name="assembly_constituency" required>
                    </div>
                    <div class="form-group">
                        <label for="parliament_constituency">Parliament Constituency *</label>
                        <input type="text" id="parliament_constituency" name="parliament_constituency" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="pincode">Pincode *</label>
                        <input type="text" id="pincode" name="pincode" required>
                    </div>
                    <div class="form-group">
                        <label for="ward">Ward Number / Municipality / Panchayat *</label>
                        <input type="text" id="ward" name="ward" required>
                    </div>
                </div>
            </fieldset>
            <!-- Identity Verification -->
            <fieldset>
                <legend>Identity Verification</legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="voter_id">Voter ID (EPIC Number) *</label>
                        <input type="text" id="voter_id" name="voter_id" required>
                    </div>
                    <div class="form-group">
                        <label for="aadhaar">Aadhaar Number</label>
                        <input type="text" id="aadhaar" name="aadhaar">
                    </div>
                </div>
            </fieldset>
            <!-- Demographic & Social Details -->
            <fieldset>
                <legend>Demographic & Social Details</legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="marital_status">Marital Status *</label>
                        <select id="marital_status" name="marital_status" required>
                            <option value="">Select Marital Status</option>
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Divorced">Divorced</option>
                            <option value="Widowed">Widowed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="occupation">Occupation *</label>
                        <input type="text" id="occupation" name="occupation" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="income_range">Income Range</label>
                        <input type="text" id="income_range" name="income_range" placeholder="e.g., 0-2.5L, 2.5L-5L, etc.">
                    </div>
                    <div class="form-group">
                        <label for="education">Education Level *</label>
                        <input type="text" id="education" name="education" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="">Select Category</option>
                        <option value="SC">SC</option>
                        <option value="ST">ST</option>
                        <option value="OBC">OBC</option>
                        <option value="General">General</option>
                    </select>
                </div>
            </fieldset>
            <!-- Party-Specific Information -->
            <fieldset>
                <legend>Party-Specific Membership Information</legend>
                <div class="form-group">
                    <label for="membership_type">Membership Type *</label>
                    <select id="membership_type" name="membership_type" required>
                        <option value="">Select Membership Type</option>
                        <option value="Primary">Primary</option>
                        <option value="Active">Active</option>
                        <option value="Lifetime">Lifetime</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Party Wings (optional):</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="party_wings[]" value="Youth Wing"> Youth Wing</label>
                        <label><input type="checkbox" name="party_wings[]" value="Women's Wing"> Women's Wing</label>
                        <label><input type="checkbox" name="party_wings[]" value="Minority Wing"> Minority Wing</label>
                        <label><input type="checkbox" name="party_wings[]" value="SC/ST Wing"> SC/ST Wing</label>
                        <label><input type="checkbox" name="party_wings[]" value="Trade Union Wing"> Trade Union Wing</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Interests / Areas Willing to Contribute:</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="interests[]" value="Social Media Promotion"> Social Media Promotion</label>
                        <label><input type="checkbox" name="interests[]" value="Ground Volunteering"> Ground Volunteering</label>
                        <!-- <label><input type="checkbox" name="interests[]" value="Booth Management"> Booth Management</label> -->
                        <label><input type="checkbox" name="interests[]" value="Fundraising"> Fundraising</label>
                        <label><input type="checkbox" name="interests[]" value="Event Management"> Event Management</label>
                        <label><input type="checkbox" name="interests[]" value="Voter Awareness Campaigns"> Voter Awareness Campaigns</label>
                    </div>
                </div>
            </fieldset>
            <!-- Booth-Level Mapping -->
            <fieldset>
                <legend>Booth-Level Political Mapping</legend>
                <div class="form-row">
                    <div class="form-group">
                        <label for="booth_number">Booth Number *</label>
                        <input type="text" id="booth_number" name="booth_number" required>
                    </div>
                    <div class="form-group">
                        <label for="polling_station">Polling Station Name *</label>
                        <input type="text" id="polling_station" name="polling_station" required>
                    </div>
                </div>
            </fieldset>
            <!-- Compliance & Declarations -->
            <fieldset>
                <legend>Compliance & Declarations</legend>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="checkbox-label" style="display: flex; align-items: center; color: red; font-size: 0.9em;">
                        <input type="checkbox" id="declaration" name="declaration" required style="margin-right: 2px; margin-top: 2px;">
                        I declare that I am not a member of any other political party, accept the party constitution & rules, provide true and correct information, and this membership is voluntary. *
                    </label>
                </div>
            </fieldset>
            <button type="submit">Submit Application</button>
        </form>
    </main>
</body>
</html>
