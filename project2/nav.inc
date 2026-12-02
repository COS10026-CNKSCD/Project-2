<?php
/* Shared navigation bar. The active link is chosen automatically from the current file name. */
<<<<<<< HEAD
=======
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
$current_page = basename($_SERVER['PHP_SELF']);
$nav_links = [
    'index.php' => 'Home',
    'jobs.php'  => 'Jobs',
    'apply.php' => 'Apply',
    'about.php' => 'About us'
];
<<<<<<< HEAD
?>
        <!-- ---------- Navigation bar ---------- -->
=======
$is_logged_in = !empty($_SESSION['logged_in']) || !empty($_SESSION['hr_logged_in']);
if ($is_logged_in) {
    $nav_links['manage.php'] = 'Management';
}
?>
        <!-- Navigation bar -->
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
        <nav>
            <!-- Left side: logo and page links -->
            <div class="nav-left">

                <!-- Company logo: clicking it returns to the Home page -->
                <a href="index.php" class="logo">
                    <img src="images/logo_.png" alt="C-Group Clean Energy logo">
                </a>

                <!-- Page links -->
                <div class="navigation_links">
<?php foreach ($nav_links as $file => $label) { ?>
<?php if ($file === $current_page) { ?>
                    <a href="<?php echo $file; ?>" class="active" aria-current="page"><?php echo $label; ?></a>
<?php } else { ?>
                    <a href="<?php echo $file; ?>"><?php echo $label; ?></a>
<?php } ?>
<?php } ?>
                </div>

            </div>

            <!-- Right side: search form for job titles or keywords -->
            <form class="search_form" action="jobs.php" method="get">
                <input
                    type="search"
                    name="keyword"
<<<<<<< HEAD
=======
                    value="<?php echo htmlspecialchars($keyword ?? ''); ?>"
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
                    placeholder="Search jobs or keywords..."
                    aria-label="Search jobs or keywords">
                <button type="submit">Search</button>
            </form>

        </nav>