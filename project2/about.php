<?php
require_once 'settings.php';          // gives $conn (made by Member 2)

$page_title = "About Us | G03 Clean Energy";
$page_description = "Meet the COS10026 student team behind the G03 Clean Energy website.";
$page_keywords = "COS10026, G03 Clean Energy, About Us, team, members, project contributions";
$page_css = ["about.css"];
$extra_head = '
    <!-- Embedded CSS -->
    <style>
        main h1, h2, h3 {
            font-family: "Trebuchet MS", sans-serif;
            line-height: 1.25;
        }
    </style>';
include 'header.inc';
include 'nav.inc';

// Retrieve member information and contributions from normalised tables
$members = [];
$query_error = null;
$query = "SELECT
            m.member_no, m.member_name, m.student_id, m.member_role,
            m.quote_vi, m.quote_en,
            COALESCE(p1.contribution, '') AS p1_contribution,
            COALESCE(p2.contribution, '') AS p2_contribution
        FROM members AS m
        LEFT JOIN member_contributions AS p1
            ON m.member_no = p1.member_no
            AND p1.project_no = 1
        LEFT JOIN member_contributions AS p2
            ON m.member_no = p2.member_no
            AND p2.project_no = 2
        ORDER BY m.member_no";

$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $members[] = $row;
    }
    mysqli_free_result($result);
} else {
    $query_error = mysqli_error($conn);
    error_log('about.php query failed: ' . $query_error);
}
?>

    <main id="main-content">
        <!-- Section 1: Team introduction includes: group name, class day/time (nested list) -->
        <section class="team-intro-section">
            <div class="page-container">
                <div class="team-intro-text">
                    <h1>About Our Team</h1>
                </div>

                <!-- The requirement for nested list -->
                <ul class="group-info">
                    <li style="list-style-type: square;"> Group name: <strong>CAYNGAYKHONGSOCHETDUNG</strong>
                        <ul>
                            <li style="list-style-type: disc"><strong>Class day:</strong> Friday</li>
                            <li style="list-style-type: disc"><strong>Class time:</strong> 8 a.m - 12 p.m</li>
                            <li style="list-style-type: disc"><strong>Campus:</strong> Swinburne Can Tho</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Section 2: A single GROUP photo (not individual), <300 KB located on the right column -->
        <section class="photo-section">
            <div class="page-container">
                <div class="group-story-layout">

                    <!-- Left column: Group story -->
                    <div class="group-story">
                        <h2>Our Story</h2>
                        <p>Four individuals, different personalities, but one shared goal.</p>
                        <p>Throughout this project, we learned to collaborate, overcome challenges, and turn our ideas into a website.</p>

                        <!-- quoting a statement from someone, recommend to use blockquote -->
                        <blockquote>
                            <p>"Alone we can do so little; together we can do so much."</p>
                            <footer>- Helen Keller</footer>
                        </blockquote>
                    </div>
                    <figure class="group-photo">
                        <img src="./images/group_photo.jpg" alt="Four members of the COS10026 web project team at Swinburne Can Tho">
                        <figcaption>Figure 1. Our COS10026 project team</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- Section 3: Member contributions and quotes (data comes from the database) -->
        <section class="members-section">
            <div class="page-container">
                <h2>Behind the Project</h2>
                <p>Each member plays a part in shaping this web project.</p>
<?php if ($query_error !== null) { ?>
                <p>Unable to load team information right now.</p>
<?php } elseif (empty($members)) { ?>
                <p>Team information is not available yet.</p>
<?php } else { ?>
                <dl class="members-list">
<?php foreach ($members as $m) {
    $p1 = trim((string)$m['p1_contribution']);
    $p2 = trim((string)$m['p2_contribution']);
    $quote_vi = trim((string)($m['quote_vi'] ?? ''));
    $quote_en = trim((string)($m['quote_en'] ?? ''));
?>
                    <div class="member-profile">
                        <dt class="member-name"><?php echo htmlspecialchars((string)$m['member_name']); ?></dt>
                        <dd><span class="student-id">Student ID: <?php echo htmlspecialchars((string)$m['student_id']); ?></span></dd>
                        <dd><strong>Role:</strong> <?php echo htmlspecialchars((string)$m['member_role']); ?></dd>
                        <dd><strong>Project Part 1:</strong> <?php echo htmlspecialchars($p1 !== '' ? $p1 : 'To be updated'); ?></dd>
                        <dd><strong>Project Part 2:</strong> <?php echo htmlspecialchars($p2 !== '' ? $p2 : 'To be updated'); ?></dd>
                        <dd class="member-quote">
                            <?php if ($quote_vi !== '') { ?>
                            <p class="vietnamese-quote">“<?php echo htmlspecialchars($quote_vi); ?>”</p>
                            <?php } ?>
                            <?php if ($quote_en !== '') { ?>
                            <p class="eng-quote"><strong>English translation:</strong> “<?php echo htmlspecialchars($quote_en); ?>”</p>
                            <?php } ?>
                        </dd>
                    </div>
<?php } ?>
                </dl>
<?php } ?>
            </div>
        </section>

        <!-- Section 4: Fun facts table with caption (e.g. dream job, coding snack, hometown) -->
        <section class="facts-section">
            <div class="page-container">
                <h2>Beyond the Code</h2>
                <p>Here are a few fun facts about our team.</p>
                <div class="facts-table-container">
                    <table class="facts-table">
                        <caption>Fun facts about our team members</caption>
                        <thead>
                            <tr>
                                <th scope="col">Member</th>
                                <th scope="col">Dream Job</th>
                                <th scope="col">Favourite Coding Snack</th>
                                <th scope="col">Hometown</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <th scope="row">Vy Ái</th>
                                <td>Robotics Software Engineer</td>
                                <td>Matcha KitKat</td>
                                <td>Cần Thơ</td>
                            </tr>

                            <tr>
                                <th scope="row">Thanh Ngân</th>
                                <td>Cybersecurity Specialist</td>
                                <td>Popcorn</td>
                                <td>Vĩnh Long</td>
                            </tr>

                            <tr>
                                <th scope="row">Bảo Ngọc</th>
                                <td>Pentest</td>
                                <td>Chocolate</td>
                                <td>Sóc Trăng</td>
                            </tr>

                            <tr>
                                <th scope="row">Triều Vĩ</th>
                                <td>Game Director</td>
                                <td>Cheetos</td>
                                <td>Cần Thơ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Section 5: Acknowledgement of Country -->
        <section class="country-acknowledgement-section">
            <div class="country-acknowledgement-content">
                <h2>Acknowledgement of Country</h2>
                <p>Our team acknowledge Aboriginal and Torres Strait Islander peoples as the First Peoples of Australia and recognise their continuing connections to Country, culture, and community. We pay our respects to Elders past and present.</p>
                <h3>Why this matters</h3>
                <p>As students working on a project in an Australian educational context, we include this acknowledgement to express respect for the histories, cultures, and continuing contributions of Aboriginal and Torres Strait Islander peoples.</p>
            </div>
        </section>
    </main>

    <!-- Shared footer (footer.inc also closes </body> and </html>) -->
<?php include 'footer.inc'; ?>