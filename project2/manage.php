<?php
// Start the session so the current HR login details can be accessed.
session_start();

// Access control: redirect visitors who are not logged in as HR managers.
if (
    (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true)
    && (!isset($_SESSION['hr_logged_in']) || $_SESSION['hr_logged_in'] !== true)
) {
    header("Location: login.php");
    exit();
}

// Load the database connection settings.
require_once("settings.php");

// Store feedback messages shown after a status update or deletion.
$message = "";
$message_type = ""; // success or error

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || strlen($_SESSION['csrf_token']) !== 64) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
$is_manager_action = $_SERVER['REQUEST_METHOD'] === 'POST'
    && in_array($_POST['action'] ?? '', ['update_status', 'delete_by_job'], true);
$valid_csrf_token = isset($_POST['csrf_token'])
    && is_string($_POST['csrf_token'])
    && hash_equals($csrf_token, $_POST['csrf_token']);

if ($is_manager_action && !$valid_csrf_token) {
    $message = "Invalid security token. Please reload the page and try again.";
    $message_type = "error";
}

// Split comma or semicolon-separated skill values into individual items.
function split_skills($skills)
{
    $skills = trim((string)$skills);
    if ($skills === '') {
        return [];
    }

    $items = preg_split('/\s*[,;]\s*/', $skills);
    $items = array_filter(array_map('trim', $items), 'strlen');
    return array_values($items);
}

// Handle status updates submitted from a table row.
if ($is_manager_action && $_POST['action'] === 'update_status' && $valid_csrf_token) {
    // Validate the EOI number and allow only the approved status values.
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

// Handle deletion of every EOI record that matches a job reference.
if ($is_manager_action && $_POST['action'] === 'delete_by_job' && $valid_csrf_token) {
    $del_job_ref = trim($_POST['delete_job_ref'] ?? '');

    if ($del_job_ref === '') {
        $message = "Please enter a job reference to delete.";
        $message_type = "error";
    } elseif (($_POST['confirm_delete'] ?? '') !== 'yes') {
        $message = "Please confirm that you understand these EOI records will be permanently deleted.";
        $message_type = "error";
    } else {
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
    }
}

// Read search and sorting values from the URL query string.
$search_job   = trim($_GET['job_reference'] ?? '');
$search_fname = trim($_GET['first_name'] ?? '');
$search_lname = trim($_GET['last_name'] ?? '');

// Limit sorting to known database columns to prevent unsafe SQL input.
$allowed_sort_columns = [
    'EOInumber', 'job_reference', 'first_name', 'last_name',
    'date_of_birth', 'gender', 'suburb', 'state', 'postcode', 'status'
];
// Use EOInumber as the default sort column and ASC as the default direction.
$sort_by  = in_array($_GET['sort_by'] ?? '', $allowed_sort_columns, true) ? $_GET['sort_by'] : 'EOInumber';
$sort_dir = (strtoupper($_GET['sort_dir'] ?? '') === 'DESC') ? 'DESC' : 'ASC';

// Select EOI details and retrieve skills from the normalised table.
$sql = "SELECT EOInumber, job_reference, first_name, last_name,
               date_of_birth, gender, address, suburb, state,
               postcode, email, phone,
               (
                   SELECT GROUP_CONCAT(skill ORDER BY skill SEPARATOR ', ')
                   FROM eoi_skills
                   WHERE eoi_skills.EOInumber = eoi.EOInumber
               ) AS skills,
               other_skills, status
        FROM eoi";
        
// Build prepared-query conditions only for fields that contain search text.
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

// Append the search filters using AND when more than one filter is active.
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY $sort_by $sort_dir";

// Prepare and execute the final search query with bound parameters.
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Configure shared page include variables and render the common page layout.
$page_title = "HR Management";
$page_css = ["manage.css"];
include 'header.inc';
include 'nav.inc';
?>
<main class="management-page">
    <!-- Page heading and logged-in account actions -->
    <div class="management-heading">
        <h1>HR Management</h1>
        <div class="account-actions">
            <span><?= htmlspecialchars($_SESSION['hr_username'] ?? $_SESSION['username'] ?? 'HR Manager') ?></span>
            <a href="logout.php" class="btn btn-logout">Log Out</a>
        </div>
    </div>

    <!-- Display success or error feedback after a submitted action -->
    <?php if ($message !== ''): ?>
        <div class="alert <?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Search, sorting and deletion controls -->
    <div class="toolbar">
        <!-- Search and sort form -->
        <div class="card">
            <h3>Search & Sort EOI Records</h3>
            <form method="GET" action="manage.php">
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
                    <!-- Apply search/sort filters or return to the unfiltered view -->
                    <button type="submit" class="btn-primary">Apply</button>
                    <a href="manage.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Delete all records belonging to one job reference -->
        <div class="card">
            <h3>Delete EOI Records by Job Reference</h3>
            <form method="POST" action="manage.php">
                <input type="hidden" name="action" value="delete_by_job">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                <label>Job Reference</label>
                <input type="text" name="delete_job_ref" required style="margin-top: 5px;">
                <label class="delete-commitment">
                    <input type="checkbox" name="confirm_delete" value="yes" required>
                    <span>I understand this permanently deletes all EOI records for this job reference.</span>
                </label>
                <button type="submit" class="btn-danger">Delete Records</button>
            </form>
        </div>
    </div>

    <!-- EOI records table -->
    <div class="table-wrap">
        <table>
            <thead>
                <!-- Column headings for all applicant and EOI details -->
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
                        <?php
                        // Put each selected skill on its own row, keeping other skills together.
                        $skills = split_skills($row['skills']);
                        $other_skills = trim((string)$row['other_skills']);
                        $skill_rows = array_merge(
                            array_map(fn($skill) => ['type' => 'skills', 'value' => $skill], $skills),
                            $other_skills === '' ? [] : [['type' => 'other_skills', 'value' => $other_skills]]
                        );
                        if (empty($skill_rows)) {
                            $skill_rows = [['type' => '', 'value' => '']];
                        }
                        ?>
                        <?php foreach ($skill_rows as $skill_row): ?>
                            <tr>
                                <!-- Applicant details are repeated beside each individual skill. -->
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
                                <td><?= $skill_row['type'] === 'skills' ? htmlspecialchars($skill_row['value']) : '' ?></td>
                                <td><?= $skill_row['type'] === 'other_skills' ? htmlspecialchars($skill_row['value']) : '' ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td>
                                    <!-- Form for changing this EOI's status. -->
                                    <form method="POST" action="manage.php?<?= htmlspecialchars($_SERVER['QUERY_STRING']) ?>" class="inline-form">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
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
                        <?php endforeach; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- Message shown when no records match the search filters -->
                    <tr><td colspan="16" style="text-align:center;">No EOI records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Shared footer and closing page markup -->
<?php include 'footer.inc'; ?>
<?php
// Release the prepared statement and database connection.
$stmt->close();
$conn->close();
?>