<?php
/* Shared footer + closing tags. Needs the session (started in header.inc). */
$is_logged_in = !empty($_SESSION['logged_in']);
?>
    <!-- Shared footer -->
    <footer class="footer">

        <!-- Top part: 4 columns -->
        <div class="footer-main">

            <!-- Column 1: company introduction -->
            <div class="footer-column">
                <h3>G03 Clean Energy</h3>
                <p>Delivering clean, safe and sustainable energy solutions for communities.</p>
            </div>

            <!-- Column 2: quick links to the main pages -->
            <div class="footer-column">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="jobs.php">Jobs</a>
                <a href="apply.php">Apply</a>
                <a href="about.php">About us</a>
<?php if ($is_logged_in) { ?>
                <a href="manage.php">Manage EOIs</a>
                <a href="logout.php">Logout</a>
<?php } else { ?>
                <a href="login.php">HR Login</a>
<?php } ?>
            </div>

            <!-- Column 3: project links -->
            <div class="footer-column">
                <h3>Project Links</h3>
                <a href="https://student-team-bgzfvh3f.atlassian.net/jira/software/projects/SCRUM/boards/1?filter=&groupBy=subtask" target="_blank" rel="noopener">Jira Board</a>
<<<<<<< HEAD
                <a href="https://github.com/COS10026-CNKSCD/Project-1" target="_blank" rel="noopener">GitHub Repository</a>
=======
                <a href="https://github.com/COS10026-CNKSCD/Project-2" target="_blank" rel="noopener">GitHub Repository</a>
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
            </div>

            <!-- Column 4: contact information -->
            <div class="footer-column">
                <h3>Contact</h3>
                <a href="mailto:info@cgroup.com">info@cgroup.com</a>
                <p>Phone: 0123 456 789</p>
            </div>

        </div>
    </footer>

</body>
</html>