<?php
session_start();

// 1. Block access if not logged in
if (
    (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true)
    && (!isset($_SESSION['hr_logged_in']) || $_SESSION['hr_logged_in'] !== true)
) {
    header("Location: login.php");
    exit();
}

require_once("settings.php");

$message = "";
$message_type = ""; // 'success' or 'error'

// 2. Update EOI status (New, Current, Final)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $eoi_id = filter_input(INPUT_POST, 'EOInumber', FILTER_VALIDATE_INT);
    $new_status = $_POST['status'] ?? '';
    $allowed_statuses = ['New', 'Current', 'Final'];

    if ($eoi_id && in_array($new_status, $allowed_statuses, true)) {
        $stmt = $conn->prepare("UPDATE eoi SET status = ? WHERE EOInumber = ?");
        $stmt->bind_param("si", $new_status, $eoi_id);
        if ($stmt->execute()) {
            $message = "Updated EOI #$eoi_id status to '$new_status'.";
            $message_type = "success";
        } else {
            $message = "Failed to update status.";
            $message_type = "error";
        }
        $stmt->close();
    } else {
        $message = "Invalid status update input.";
        $message_type = "error";
    }
}

// 3. Delete all EOI records by job_reference
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_by_job') {
    $del_job_ref = trim($_POST['delete_job_ref'] ?? '');

    if ($del_job_ref !== '') {
        $stmt = $conn->prepare("DELETE FROM eoi WHERE job_reference = ?");
        $stmt->bind_param("s", $del_job_ref);
        if ($stmt->execute()) {
            $affected = $stmt->affected_rows;
            if ($affected > 0) {
                $message = "Deleted $affected EOI record(s) for job reference '$del_job_ref'.";
                $message_type = "success";
            } else {
                $message = "No EOI records found for job reference '$del_job_ref'.";
                $message_type = "error";
            }
        } else {
            $message = "Error deleting EOI records.";
            $message_type = "error";
        }
        $stmt->close();
    } else {
        $message = "Please enter a job reference to delete.";
        $message_type = "error";
    }
}

// 4. Search & sort with prepared statements
$search_job   = trim($_GET['job_reference'] ?? '');
$search_fname = trim($_GET['first_name'] ?? '');
$search_lname = trim($_GET['last_name'] ?? '');

$allowed_sort_columns = [
    'EOInumber', 'job_reference', 'first_name', 'last_name',
    'date_of_birth', 'gender', 'suburb', 'state', 'postcode', 'status'
];
$sort_by  = in_array($_GET['sort_by'] ?? '', $allowed_sort_columns, true) ? $_GET['sort_by'] : 'EOInumber';
$sort_dir = (strtoupper($_GET['sort_dir'] ?? '') === 'DESC') ? 'DESC' : 'ASC';

$sql = "SELECT EOInumber, job_reference, first_name, last_name, date_of_birth, gender,
               address, suburb, state, postcode, email, phone, skills, other_skills, status
        FROM eoi";
$conditions = [];
$params = [];
$types = "";

if ($search_job !== '') {
    $conditions[] = "job_reference LIKE ?";
    $params[] = "%" . $search_job . "%";
    $types .= "s";
}

if ($search_fname !== '') {
    $conditions[] = "first_name LIKE ?";
    $params[] = "%" . $search_fname . "%";
    $types .= "s";
}

if ($search_lname !== '') {
    $conditions[] = "last_name LIKE ?";
    $params[] = "%" . $search_lname . "%";
    $types .= "s";
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY $sort_by $sort_dir";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management - EOI Records</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/management.css">
</head>
<body>
<div class="container">
    <header>
        <h1>HR Management</h1>
        <div>
            <span><?= htmlspecialchars($_SESSION['hr_username'] ?? $_SESSION['username'] ?? 'HR Manager') ?></span>
            <a href="logout.php" class="btn btn-logout">Log Out</a>
        </div>
    </header>

    <?php if ($message !== ''): ?>
        <div class="alert <?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="toolbar">
        <div class="card">
            <h3>Search & Sort EOI Records</h3>
            <form method="GET" action="management.php">
                <div class="form-grid">
                    <div>
                        <label>Job Reference</label>
                        <input type="text" name="job_reference" value="<?= htmlspecialchars($search_job) ?>">
                    </div>
                    <div>
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($search_fname) ?>">
                    </div>
                    <div>
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($search_lname) ?>">
                    </div>
                    <div>
                        <label>Sort By</label>
                        <select name="sort_by">
                            <?php foreach ($allowed_sort_columns as $col): ?>
                                <option value="<?= $col ?>" <?= $sort_by === $col ? 'selected' : '' ?>><?= $col ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label>Direction</label>
                        <select name="sort_dir">
                            <option value="ASC" <?= $sort_dir === 'ASC' ? 'selected' : '' ?>>ASC</option>
                            <option value="DESC" <?= $sort_dir === 'DESC' ? 'selected' : '' ?>>DESC</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top: 12px; display: flex; gap: 10px;">
                    <button type="submit" class="btn-primary">Apply</button>
                    <a href="management.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card">
            <h3>Delete EOI Records by Job Reference</h3>
            <form method="POST" action="management.php" onsubmit="return confirm('Delete all EOI records with this job_reference?');">
                <input type="hidden" name="action" value="delete_by_job">
                <label>Job Reference</label>
                <input type="text" name="delete_job_ref" required style="margin-top: 5px;">
                <button type="submit" class="btn-danger">Delete Records</button>
            </form>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>EOInumber</th>
                    <th>job_reference</th>
                    <th>first_name</th>
                    <th>last_name</th>
                    <th>date_of_birth</th>
                    <th>gender</th>
                    <th>address</th>
                    <th>suburb</th>
                    <th>state</th>
                    <th>postcode</th>
                    <th>email</th>
                    <th>phone</th>
                    <th>skills</th>
                    <th>other_skills</th>
                    <th>status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['EOInumber']) ?></td>
                            <td><?= htmlspecialchars($row['job_reference']) ?></td>
                            <td><?= htmlspecialchars($row['first_name']) ?></td>
                            <td><?= htmlspecialchars($row['last_name']) ?></td>
                            <td><?= htmlspecialchars($row['date_of_birth']) ?></td>
                            <td><?= htmlspecialchars($row['gender']) ?></td>
                            <td><?= htmlspecialchars($row['address']) ?></td>
                            <td><?= htmlspecialchars($row['suburb']) ?></td>
                            <td><?= htmlspecialchars($row['state']) ?></td>
                            <td><?= htmlspecialchars($row['postcode']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['skills']) ?></td>
                            <td><?= htmlspecialchars($row['other_skills']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td>
                                <form method="POST" action="management.php?<?= htmlspecialchars($_SERVER['QUERY_STRING']) ?>" class="inline-form">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="EOInumber" value="<?= (int)$row['EOInumber'] ?>">
                                    <select name="status">
                                        <option value="New" <?= $row['status'] === 'New' ? 'selected' : '' ?>>New</option>
                                        <option value="Current" <?= $row['status'] === 'Current' ? 'selected' : '' ?>>Current</option>
                                        <option value="Final" <?= $row['status'] === 'Final' ? 'selected' : '' ?>>Final</option>
                                    </select>
                                    <button type="submit" class="btn-update">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="16" style="text-align:center;">No EOI records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>