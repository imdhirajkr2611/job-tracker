<?php
require_once "db_connect.php";

// --- Filter handling ---
$filter = isset($_GET['status']) ? $_GET['status'] : 'All';
$sql = "SELECT * FROM applications";
if ($filter !== 'All') {
    $stmt = $conn->prepare("SELECT * FROM applications WHERE status = ? ORDER BY applied_date DESC");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql . " ORDER BY applied_date DESC");
}

// --- Dashboard summary counts ---
$summary = [];
$summaryQuery = $conn->query("SELECT status, COUNT(*) as count FROM applications GROUP BY status");
while ($row = $summaryQuery->fetch_assoc()) {
    $summary[$row['status']] = $row['count'];
}
$totalApplied = array_sum($summary);
$totalInterviews = $summary['Interview'] ?? 0;
$totalOffers = $summary['Offer'] ?? 0;
$responseRate = $totalApplied > 0
    ? round((($totalInterviews + $totalOffers + ($summary['Rejected'] ?? 0)) / $totalApplied) * 100)
    : 0;

$statuses = ['All', 'Applied', 'Interview', 'Offer', 'Rejected', 'No Response'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Application Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Job Application Tracker</h1>
            <a href="add_application.php" class="btn btn-primary">+ Add Application</a>
        </header>

        <!-- Dashboard Summary Cards -->
        <div class="summary-cards">
            <div class="card">
                <span class="card-number"><?= $totalApplied ?></span>
                <span class="card-label">Total Applied</span>
            </div>
            <div class="card">
                <span class="card-number"><?= $totalInterviews ?></span>
                <span class="card-label">Interviews</span>
            </div>
            <div class="card">
                <span class="card-number"><?= $totalOffers ?></span>
                <span class="card-label">Offers</span>
            </div>
            <div class="card">
                <span class="card-number"><?= $responseRate ?>%</span>
                <span class="card-label">Response Rate</span>
            </div>
        </div>

        <!-- Filter bar -->
        <div class="filter-bar">
            <?php foreach ($statuses as $s): ?>
                <a href="?status=<?= urlencode($s) ?>"
                   class="filter-pill <?= $filter === $s ? 'active' : '' ?>">
                    <?= htmlspecialchars($s) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Applications Table -->
        <table class="app-table">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>Role</th>
                    <th>Applied On</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if (!empty($row['job_link'])): ?>
                                    <a href="<?= htmlspecialchars($row['job_link']) ?>" target="_blank"><?= htmlspecialchars($row['company_name']) ?></a>
                                <?php else: ?>
                                    <?= htmlspecialchars($row['company_name']) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['role_title']) ?></td>
                            <td><?= htmlspecialchars($row['applied_date']) ?></td>
                            <td><?= htmlspecialchars($row['source'] ?? '-') ?></td>
                            <td><span class="status-badge status-<?= strtolower(str_replace(' ', '-', $row['status'])) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                            <td class="notes-cell"><?= htmlspecialchars($row['notes'] ?? '') ?></td>
                            <td class="actions-cell">
                                <a href="edit_application.php?id=<?= $row['id'] ?>" class="btn-icon">Edit</a>
                                <a href="delete_application.php?id=<?= $row['id'] ?>" class="btn-icon btn-danger" onclick="return confirm('Delete this application?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="empty-state">No applications found. Click "+ Add Application" to get started.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
