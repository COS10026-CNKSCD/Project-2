<?php
/* HR login. Session variables (agree with Member 3):
   $_SESSION['logged_in'], $_SESSION['user_id'], $_SESSION['username'] */
session_start();
require_once 'settings.php';          // gives $conn

// Already logged in -> go straight to the management page
if (!empty($_SESSION['logged_in'])) {
    header("Location: manage.php");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        // Prepared statement: protects against SQL injection
        $stmt = mysqli_prepare($conn, "SELECT user_id, username, password_hash FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['username']  = $user['username'];
<<<<<<< HEAD
=======
            $_SESSION['hr_logged_in'] = true;
            $_SESSION['hr_username']  = $user['username'];
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
            header("Location: manage.php");
            exit();
        }
        // Same message for wrong user or wrong password
        $error = "Invalid username or password.";
    }
}

$page_title = "HR Login";
$page_css   = ["login.css"];
include 'header.inc';
include 'nav.inc';
?>

    <main id="main-content" class="login-page">
        <section class="login-box">
            <h1>HR Manager Login</h1>
<?php if ($error !== "") { ?>
            <p class="login-error" role="alert"><?php echo htmlspecialchars($error); ?></p>
<?php } ?>
            <form method="post" action="login.php">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Log in</button>
            </form>
        </section>
    </main>

<?php include 'footer.inc'; ?>