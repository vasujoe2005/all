<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidate') {
    die("Access denied");
}

require_once '../includes/db_connect.php';

if (!isset($_GET['id'])) {
    die("Application ID missing");
}

$app_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch detailed application info
$sql = "SELECT applications.*, jobs.title, jobs.employer_name_temp, jobs.posted_by, 
        jobs.location, users.name as candidate_name, users.email
        FROM applications 
        JOIN jobs ON applications.job_id = jobs.id 
        JOIN users ON applications.candidate_id = users.id 
        WHERE applications.id = $app_id AND applications.candidate_id = $user_id";

// Note: I need to handle 'employer_name' correctly. 
// Use a simpler join if employer_name is not in jobs
$sql = "SELECT applications.*, jobs.title, jobs.location, 
        users.name as candidate_name, employer_users.name as company_name
        FROM applications 
        JOIN jobs ON applications.job_id = jobs.id 
        JOIN users ON applications.candidate_id = users.id
        LEFT JOIN users as employer_users ON jobs.posted_by = employer_users.id
        WHERE applications.id = $app_id AND applications.candidate_id = $user_id";

$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("Application not found.");
}

$data = $result->fetch_assoc();
$status = $data['status'];
$date = date('F d, Y');

// Define Content based on status
$subject = "";
$body = "";

if ($status == 'Shortlisted') {
    $subject = "Notification of Shortlisting";
    $body = "We are pleased to inform you that your application for the position of <b>{$data['title']}</b> has been shortlisted. <br><br>
    Our recruitment team was impressed with your qualifications and experience. We are currently finalizing the interview schedules and will contact you shortly with further details regarding the next steps in our selection process.<br><br>
    Thank you for your interest in joining our team.";
} 
elseif ($status == 'Interview Scheduled') {
    // Fetch interview details
    $int_res = $conn->query("SELECT * FROM interviews WHERE application_id = $app_id ORDER BY id DESC LIMIT 1");
    $int_details = "";
    if ($int_res->num_rows > 0) {
        $int = $int_res->fetch_assoc();
        $int_date = date('F d, Y h:i A', strtotime($int['scheduled_at']));
        $int_details = "<br><b>Date & Time:</b> $int_date <br><b>Mode:</b> {$int['mode']}";
    }
    
    $subject = "Interview Invitation";
    $body = "Congratulations! We would like to invite you for an interview for the position of <b>{$data['title']}</b>. <br><br>
    Please find the details of the scheduled interview below:
    $int_details
    <br><br>
    Please ensure you are available 10 minutes prior to the scheduled time. We look forward to speaking with you.";
}
elseif ($status == 'Hired') {
    $subject = "Offer of Employment";
    $body = "We are delighted to offer you the position of <b>{$data['title']}</b> at <b>{$data['company_name']}</b>. <br><br>
    Your skills and experience will be an ideal fit for our creative team. We are confident that you will make a significant contribution to the success of our company.<br><br>
    Please consider this letter as a formal offer. Detailed terms of employment and joining formalities will be shared in a separate communication.";
}
elseif ($status == 'Rejected') {
    $subject = "Update on your Application";
    $body = "Thank you for giving us the opportunity to consider your application for the position of <b>{$data['title']}</b>. <br><br>
    We have received a large number of applications, and after careful review, we regret to inform you that we will not be proceeding with your candidacy at this time.<br><br>
    We appreciate your time and interest and wish you the best in your future career endeavors.";
}
else {
    $subject = "Application Received";
    $body = "This is to acknowledge that we have received your application for the position of <b>{$data['title']}</b>. <br><br>
    Our team is currently reviewing applications. If your profile matches our requirements, we will contact you for the next steps.<br><br>
    Thank you for your patience.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Letter - <?php echo htmlspecialchars($subject); ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; padding: 40px; max-width: 800px; margin: 0 auto; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 20px; margin-bottom: 40px; }
        .company-name { font-size: 24px; font-weight: bold; text-transform: uppercase; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .subject { font-weight: bold; font-size: 18px; margin-bottom: 20px; text-decoration: underline; }
        .content { font-size: 16px; text-align: justify; margin-bottom: 60px; }
        .footer { margin-top: 50px; }
        .signature { margin-top: 60px; font-weight: bold; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #333; color: white; border: none; cursor: pointer;">Download / Print PDF</button>
    </div>

    <div class="header">
        <div class="company-name"><?php echo htmlspecialchars($data['company_name'] ?? 'Recruitment Team'); ?></div>
        <div><?php echo htmlspecialchars($data['location']); ?></div>
    </div>

    <div class="meta">
        <div>
            To,<br>
            <b><?php echo htmlspecialchars($data['candidate_name']); ?></b><br>
            Applicant ID: #<?php echo str_pad($app_id, 4, '0', STR_PAD_LEFT); ?>
        </div>
        <div style="text-align: right;">
            Date: <?php echo $date; ?>
        </div>
    </div>

    <div class="subject">Subject: <?php echo $subject; ?></div>

    <div class="content">
        Dear <?php echo htmlspecialchars($data['candidate_name']); ?>,
        <br><br>
        <?php echo $body; ?>
    </div>

    <div class="footer">
        Sincerely,
        <div class="signature">
            Human Resources Manager<br>
            <?php echo htmlspecialchars($data['company_name'] ?? 'Company'); ?>
        </div>
    </div>
</body>
</html>
