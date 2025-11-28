<?php
// submission.php (DISPLAY ONLY — NO UPLOAD YET)
session_start();

if (!isset($_GET['jobid']) || !is_numeric($_GET['jobid'])) {
    die("Invalid job.");
}

$jobId = (int)$_GET['jobid'];

require_once 'php/connect.php';

// Fetch job info + requirements
$stmt = $conn->prepare("SELECT position_title, country, requirements FROM job_order WHERE JobOrder_Id = ? LIMIT 1");
$stmt->bind_param("i", $jobId);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Job not found.");
}

$job = $res->fetch_assoc();
$stmt->close();

/* -----------------------------------------
   CLEAN REQUIREMENT HANDLING
   - Removes ["..."]
   - Decodes JSON properly
------------------------------------------ */

$requirements = json_decode($job['requirements'], true);

// If JSON decode fails (not JSON formatted), fallback to empty array
if (!is_array($requirements)) {
    $requirements = [];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOCUMENT SUBMISSION</title>
    <link rel="stylesheet" href="styles/user-dashboard/submission.css" />
    <link rel="stylesheet" href="styles/global/global.css" />
</head>

<body class="ap20">
    <header class="userapp">
        <div class="appl">
            <a class="cc">PMDL</a>
            <a class="user11">Logged in:</a>
        </div>
    </header>
    <button class="backhome"><a href="userdash.php">HOME</a></button>

    <div class="container">
        <h2>Required Documents for: <?= htmlspecialchars($job['position_title']) ?></h2>
        <p>Country: <strong><?= htmlspecialchars($job['country']) ?></strong></p>
        <hr>

        <?php if (empty($requirements)): ?>
            <p><strong>No requirements listed for this job.</strong></p>
        <?php else: ?>
            <?php foreach ($requirements as $req): ?>
                <div class="upload-card">
                    <div class="upload-header">
                        <span class="warning-icon"><i class="fa-solid fa-circle-exclamation"></i></span>
                        <h3><?= htmlspecialchars($req) ?> <span class="required">Required</span></h3>
                    </div>

                    <p>Upload a clear copy of this requirement.</p>

                    <div class="upload-box">
                        <p><strong>Upload Box Placeholder</strong><br>(Upload function not enabled yet)</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <footer class="footer01">
        <div class="A-footer">
            <h4>© 2025 PMDL Recruitment Agency. All rights reserved.</h4>
        </div>
    </footer>
</body>

</html>
