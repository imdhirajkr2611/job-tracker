<?php
require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $company = $_POST['company_name'];
    $role = $_POST['role_title'];
    $link = $_POST['job_link'];
    $date = $_POST['applied_date'];
    $status = $_POST['status'];
    $source = $_POST['source'];
    $notes = $_POST['notes'];

    $stmt = $conn->prepare("INSERT INTO applications (company_name, role_title, job_link, applied_date, status, source, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $company, $role, $link, $date, $status, $source, $notes);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container container-narrow">
        <header>
            <h1>Add New Application</h1>
            <a href="index.php" class="btn btn-secondary">← Back</a>
        </header>

        <form method="POST" class="app-form">
            <label>Company Name *</label>
            <input type="text" name="company_name" required>

            <label>Role / Title *</label>
            <input type="text" name="role_title" required>

            <label>Job Posting Link</label>
            <input type="url" name="job_link" placeholder="https://...">

            <label>Applied Date *</label>
            <input type="date" name="applied_date" required>

            <label>Status</label>
            <select name="status">
                <option value="Applied">Applied</option>
                <option value="Interview">Interview</option>
                <option value="Offer">Offer</option>
                <option value="Rejected">Rejected</option>
                <option value="No Response">No Response</option>
            </select>

            <label>Source</label>
            <input type="text" name="source" placeholder="LinkedIn, Naukri, Referral...">

            <label>Notes</label>
            <textarea name="notes" rows="4" placeholder="Recruiter contact, round details, etc."></textarea>

            <button type="submit" class="btn btn-primary">Save Application</button>
        </form>
    </div>
</body>
</html>
