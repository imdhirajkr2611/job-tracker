<?php
require_once "db_connect.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $conn->prepare("UPDATE applications SET company_name=?, role_title=?, job_link=?, applied_date=?, status=?, source=?, notes=? WHERE id=?");
    $stmt->bind_param(
        "sssssssi",
        $_POST['company_name'],
        $_POST['role_title'],
        $_POST['job_link'],
        $_POST['applied_date'],
        $_POST['status'],
        $_POST['source'],
        $_POST['notes'],
        $id
    );
    $stmt->execute();
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM applications WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$app = $stmt->get_result()->fetch_assoc();

if (!$app) {
    header("Location: index.php");
    exit;
}

$statuses = ['Applied', 'Interview', 'Offer', 'Rejected', 'No Response'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container container-narrow">
        <header>
            <h1>Edit Application</h1>
            <a href="index.php" class="btn btn-secondary">← Back</a>
        </header>

        <form method="POST" class="app-form">
            <label>Company Name *</label>
            <input type="text" name="company_name" value="<?= htmlspecialchars($app['company_name']) ?>" required>

            <label>Role / Title *</label>
            <input type="text" name="role_title" value="<?= htmlspecialchars($app['role_title']) ?>" required>

            <label>Job Posting Link</label>
            <input type="url" name="job_link" value="<?= htmlspecialchars($app['job_link'] ?? '') ?>">

            <label>Applied Date *</label>
            <input type="date" name="applied_date" value="<?= htmlspecialchars($app['applied_date']) ?>" required>

            <label>Status</label>
            <select name="status">
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= $s ?>" <?= $app['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>

            <label>Source</label>
            <input type="text" name="source" value="<?= htmlspecialchars($app['source'] ?? '') ?>">

            <label>Notes</label>
            <textarea name="notes" rows="4"><?= htmlspecialchars($app['notes'] ?? '') ?></textarea>

            <button type="submit" class="btn btn-primary">Update Application</button>
        </form>
    </div>
</body>
</html>
