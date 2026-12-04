<?php
// Page information
$page_title = "Jobs | G03 Clean Energy";
$page_description = "Explore job vacancies at G03 Clean Energy.";
$page_keywords = "G03 Clean Energy, careers, job vacancies";
$page_css = ["jobs.css"];

// Connect to the database
require_once "settings.php";

// Enable exceptions for database queries
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Retrieve the search keyword from the navigation form
    $keyword = $_GET["keyword"] ?? "";
    $keyword = is_string($keyword) ? trim($keyword) : "";

    // Retrieve jobs based on the search keyword
    if ($keyword === "") {
        $sql = "SELECT * FROM jobs ORDER BY job_reference";
        $result = mysqli_query($conn, $sql);
    } else {
        $sql = "SELECT * FROM jobs
                WHERE title LIKE ?
                OR job_reference LIKE ?
                OR description LIKE ?
                OR EXISTS (
                    SELECT 1 FROM job_items
                    WHERE job_items.job_reference = jobs.job_reference
                    AND item_text LIKE ?
                )
                ORDER BY job_reference";
        // Escape SQL wildcard characters in user input
        $escaped_keyword = addcslashes($keyword, "\\%_");
        $search = "%" . $escaped_keyword . "%";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssss",
            $search, $search, $search, $search
        );

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        mysqli_stmt_close($stmt);
    }

    // Retrieve all job responsibilities and requirements
    $items_sql = "SELECT * FROM job_items ORDER BY item_id";
    $items_result = mysqli_query($conn, $items_sql);

    // Count the number of matching jobs
    $job_count = mysqli_num_rows($result);

    // Group job items by job reference and item type
    $job_items = [];

    while ($item = mysqli_fetch_assoc($items_result)) {
        $job_items[$item["job_reference"]][$item["item_type"]][] = $item["item_text"];
    }

} catch (mysqli_sql_exception $e) {
    // Log the database error
    error_log($e->getMessage());

    // Display a user-friendly error message
    http_response_code(500);
    exit("Unable to load jobs at the moment. Please try again later.");
}

// Include the shared header
include "header.inc";
?>

<header class="hero">
    <?php include "nav.inc"; ?>
</header>

<main id="main-content">
 <?php if ($keyword === "") { ?>
    <section class="introduction">
        <p>BUILD A GREENER FUTURE</p>
        <h1>Find your career in clean energy</h1>
        <p>Help create digital experiences that make renewable energy more accessible and affordable for everyone.</p>
    </section>

    <section class="overview" id="open-positions">
        <h2>Current Job Opportunities</h2>
        <p>Explore our current job openings below and find the perfect fit for your skills and passion.</p>
    </section>

     <!-- Why Join Us -->
    <section class="join-us">

        <div class="join-us-left">
            <h2>Why Join Us?</h2>
            <p>We're building technology that connects people to a more sustainable world.</p>

            <h3>Everyone is welcome</h3>
            <p>We encourage applications from Aboriginal and Torres Strait Islander peoples and candidates of diverse backgrounds. We value inclusion and equal opportunities.</p>
        </div>

        <div class="join-us-right">
            <h3>What we offer</h3>

            <ul class="offer-grid">
                <li class="offer_1">Meaningful projects with real environmental impact</li>
                <li class="offer_2">Continuous learning and career development</li>
                <li class="offer_3">Flexible working arrangements</li>
                <li class="offer_4">Supportive, collaborative team culture</li>
            </ul>
        </div>

    </section>

    <?php } else { ?>

        <!-- Search results summary -->
        <section class="overview" id="open-positions">
            <h1>Job Search</h1>
            <h2>Search Results</h2>

            <p>
                <?php echo $job_count; ?>
                <?php echo $job_count === 1 ? "job" : "jobs"; ?>
                found for "<?php echo htmlspecialchars($keyword); ?>".
            </p>

            <?php if ($job_count === 0) { ?>
                <p>No matching jobs found. Try a different job title or keyword.</p>
            <?php } ?>

            <a href="jobs.php" class="review-positions">
                View all jobs
            </a>
        </section>

    <?php } ?>

    <!-- Display jobs dynamically -->
    <?php while ($job = mysqli_fetch_assoc($result)) { ?>

        <section class="job-card">

            <p class="job-ref">
                <strong>REF:</strong>
                <?php echo htmlspecialchars($job["job_reference"]); ?>
            </p>

            <p class="job-type">
                <strong>
                    <?php echo htmlspecialchars($job["job_type"]); ?>
                </strong>
            </p>

            <h3><?php echo htmlspecialchars($job["title"]); ?></h3>

            <p><?php echo htmlspecialchars($job["description"]); ?></p>

            <aside class="job-details">

                <div class="detail-item">
                    <p class="detail-label"><strong>Location</strong></p>
                    <p class="detail-value">
                        <?php echo htmlspecialchars($job["location"]); ?>
                    </p>
                </div>

                <div class="detail-item">
                    <p class="detail-label"><strong>Salary</strong></p>
                    <p class="detail-value">
                        <?php echo htmlspecialchars($job["salary"]); ?>
                    </p>
                </div>

                <div class="detail-item">
                    <p class="detail-label"><strong>Reports to</strong></p>
                    <p class="detail-value">
                        <?php echo htmlspecialchars($job["reports_to"]); ?>
                    </p>
                </div>

            </aside>

            <?php
            // Define the job item categories
            $categories = [
                "responsibility" => "Key Responsibilities",
                "essential" => "Essential Requirements",
                "preferable" => "Preferable Requirements"
            ];

            foreach ($categories as $type => $heading) {
            ?>

                <h4><?php echo htmlspecialchars($heading); ?></h4>

                <ul>
                    <?php
                    $items = $job_items[$job["job_reference"]][$type] ?? [];

                    foreach ($items as $item_text) {
                    ?>
                        <li><?php echo htmlspecialchars($item_text); ?></li>
                    <?php } ?>
                </ul>

            <?php } ?>

            <div class="apply-section">
                <p class="ref_num">
                    Reference number:
                    <?php echo htmlspecialchars($job["job_reference"]); ?>
                </p>

                <a href="apply.php" class="click_apply">
                    <strong>Apply Now →</strong>
                </a>
            </div>

        </section>

    <?php } ?>
    <?php if ($keyword === "") { ?>
    <!-- How to Apply -->
    <section class="apply">
        <p class="ready-to-impact">READY TO MAKE AN IMPACT?</p>

        <h2>How to Apply</h2>

        <p>We want to make your application process simple and straightforward.</p>

        <a href="#open-positions" class="review-positions">
            Review Open Positions ↑
        </a>

        <ol>
            <li>Choose a position that matches your skills.</li>
            <li>Review the job details and requirements.</li>
            <li>Open the application form on the Apply page.</li>
            <li>Enter your five-character job reference.</li>
            <li>Complete and submit your application.</li>
        </ol>
    </section>
    <?php } ?>
</main>

<?php
// Close the database connection
mysqli_close($conn);

// Include the shared footer
include "footer.inc";
?>