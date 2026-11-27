<?php
session_start();

if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'settings.php';

$page_title = "Manage EOIs";
$page_css   = ["manage.css"];
include 'header.inc';
include 'nav.inc';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $id     = (int) ($_POST['eoi_number'] ?? 0);
        $status = $_POST['new_status'] ?? '';
        if ($id > 0 && in_array($status, ['New', 'Current', 'Final'], true)) {
            $stmt = mysqli_prepare($conn, "UPDATE eoi SET status = ? WHERE EOInumber = ?");
            mysqli_stmt_bind_param($stmt, "si", $status, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $msg = "Updated EOI #$id to $status.";
        }
    }

    if (isset($_POST['delete_by_job'])) {
        $job_ref = trim($_POST['delete_job_ref'] ?? '');
        if ($job_ref !== '') {
            $stmt = mysqli_prepare($conn, "DELETE FROM eoi WHERE job_ref = ?");
            mysqli_stmt_bind_param($stmt, "s", $job_ref);
            mysqli_stmt_execute($stmt);
            $count = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            $msg = "Deleted $count EOI(s) for $job_ref.";
        }
    }
}

$job_ref    = trim($_GET['job_ref'] ?? '');
$first_name = trim($_GET['first_name'] ?? '');
$last_name  = trim($_GET['last_name'] ?? '');
$sort_by    = $_GET['sort_by'] ?? 'EOInumber';

if (!in_array($sort_by, ['EOInumber', 'job_ref', 'first_name', 'last_name', 'status'], true)) {
    $sort_by = 'EOInumber';
}

$sql    = "SELECT * FROM eoi WHERE 1=1";
$params = [];
$types  = "";

if ($job_ref !== '') {
    $sql     .= " AND job_ref LIKE ?";
    $params[] = "%$job_ref%";
    $types   .= "s";
}
if ($first_name !== '') {
    $sql     .= " AND first_name LIKE ?";
    $params[] = "%$first_name%";
    $types   .= "s";
}
if ($last_name !== '') {
    $sql     .= " AND last_name LIKE ?";
    $params[] = "%$last_name%";
    $types   .= "s";
}

$sql .= " ORDER BY $sort_by ASC";
$stmt = mysqli_prepare($conn, $sql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<main id="main-content" class="manage-page">
    <h1>EOI Management</h1>
    <p>User: <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?> | <a href="logout.php">Logout</a></p>

    <?php if ($msg !== '') { ?>
        <p><?php echo htmlspecialchars($msg); ?></p>
    <?php } ?>

    <form method="get" action="manage.php">
        <input type="text" name="job_ref" value="<?php echo htmlspecialchars($job_ref); ?>" placeholder="Job Ref">
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" placeholder="First Name">
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" placeholder="Last Name">
        <select name="sort_by">
            <option value="EOInumber" <?php if ($sort_by === 'EOInumber') echo 'selected'; ?>>EOI #</option>
            <option value="job_ref" <?php if ($sort_by === 'job_ref') echo 'selected'; ?>>Job Ref</option>
            <option value="first_name" <?php if ($sort_by === 'first_name') echo 'selected'; ?>>First Name</option>
            <option value="last_name" <?php if ($sort_by === 'last_name') echo 'selected'; ?>>Last Name</option>
            <option value="status" <?php if ($sort_by === 'status') echo 'selected'; ?>>Status</option>
        </select>
        <button type="submit">Search</button>
        <a href="manage.php">Reset</a>
    </form>

    <form method="post" action="manage.php" onsubmit="return confirm('Delete all EOIs for this job reference?');">
        <input type="text" name="delete_job_ref" placeholder="Job Ref to delete" required>
        <button type="submit" name="delete_by_job">Delete by Job Ref</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>EOI #</th>
                <th>Job Ref</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Skills</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
<?php if ($result && mysqli_num_rows($result) > 0) { ?>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['EOInumber']); ?></td>
                <td><?php echo htmlspecialchars($row['job_ref']); ?></td>
                <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['skills'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td>
                    <form method="post" action="manage.php">
                        <input type="hidden" name="eoi_number" value="<?php echo (int) $row['EOInumber']; ?>">
                        <select name="new_status">
                            <option value="New" <?php if ($row['status'] === 'New') echo 'selected'; ?>>New</option>
                            <option value="Current" <?php if ($row['status'] === 'Current') echo 'selected'; ?>>Current</option>
                            <option value="Final" <?php if ($row['status'] === 'Final') echo 'selected'; ?>>Final</option>
                        </select>
                        <button type="submit" name="update_status">Save</button>
                    </form>
                </td>
            </tr>
    <?php } ?>
<?php } else { ?>
            <tr><td colspan="8">No records found.</td></tr>
<?php } ?>
        </tbody>
    </table>
</main>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
include 'footer.inc';
?>