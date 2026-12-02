<?php
require_once 'settings.php';          // gives $conn (made by Member 2)

<<<<<<< HEAD
$page_title = "About Us";
$page_css   = ["about.css"];
=======
$page_title = "About Us | G03 Clean Energy";
$page_description = "Meet the COS10026 student team behind the G03 Clean Energy website.";
$page_keywords = "COS10026, G03 Clean Energy, About Us, team, members, project contributions";
$page_css = ["about.css"];
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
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

// Get all team members from the database (table `about`)
$members = [];
$result = mysqli_query($conn, "SELECT * FROM about ORDER BY member_no");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $members[] = $row;
    }
}
?>

    <main id="main-content">
        <!-- Section 1: Team introduction includes: group name, class day/time (nested list) -->
        <section class="team-intro-section">
            <div class="page-container">
                <div class="team-intro-text">
<<<<<<< HEAD
                    <h1>ABOUT OUR TEAM</h1>
=======
                    <h1>About Our Team</h1>
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
                </div>

                <!-- The requirement for nested list -->
                <ul class="group-info">
                    <li style="list-style-type: square;"> Group name: <strong>CAYNGAYKHONGSOCHETDUNG</strong>
                        <ul>
                            <li style="list-style-type: disc"><strong>Class day:</strong> Friday</li>
                            <li style="list-style-type: disc"><strong>Class time:</strong> [8 a.m - 12 p.m] or [8 a.m - 10 a.m]</li>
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
<<<<<<< HEAD

=======
                        <h2>Our Story</h2>
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
                        <p>Four individuals, different personalities, but one shared goal.</p>
                        <p>Throughout this project, we learned to collaborate, overcome challenges, and turn our ideas into a website.</p>

                        <!-- quoting a statement from someone, recommend to use blockquote -->
                        <blockquote>
                            <p>"Alone we can do so little; together we can do so much."</p>
                            <footer>- Helen Keller</footer>
                        </blockquote>
                    </div>
                    <figure class="group-photo">
<<<<<<< HEAD
                        <img src="./images/group_photo.jpg" alt="group_photo">
=======
                        <img src="./images/group_photo.jpg" alt="Four members of the COS10026 web project team at Swinburne Can Tho">
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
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
<?php if (empty($members)) { ?>
                <p>Team information is not available yet.</p>
<?php } ?>
                <dl class="members-list">
<?php foreach ($members as $m) { ?>
                    <div class="member-profile">
<<<<<<< HEAD
                        <dt><h3><?php echo htmlspecialchars($m['member_name']); ?></h3></dt>
=======
                        <dt class="member-name"><?php echo htmlspecialchars($m['member_name']); ?></dt>
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
                        <dd><span class="student-id">Student ID: <?php echo htmlspecialchars($m['student_id']); ?></span></dd>
                        <dd><strong>Role:</strong> <?php echo htmlspecialchars($m['member_role']); ?></dd>
                        <dd><strong>Project Part 1:</strong> <?php echo htmlspecialchars($m['p1_contribution']); ?></dd>
                        <dd><strong>Project Part 2:</strong> <?php echo htmlspecialchars($m['p2_contribution']); ?></dd>
                        <dd class="member-quote">
                            <p class="vietnamese-quote">“<?php echo htmlspecialchars($m['quote_vi']); ?>”</p>
                            <p class="eng-quote"><strong>English translation:</strong> “<?php echo htmlspecialchars($m['quote_en']); ?>”</p>
                        </dd>
                    </div>
<?php } ?>
                </dl>
            </div>
        </section>

        <!-- Section 4: Fun facts table with caption (e.g. dream job, coding snack, hometown) -->
        <section class="facts-section">
            <div class="page-container">
                <h2>Beyond the Code</h2>
                <p>Here are a few fun facts about our team.</p>
                <div class="facts-table-container">
                    <table class="facts-table">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Dream Job</th>
                                <th>Favourite Coding Snack</th>
                                <th>Hometown</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <th>Vy Ái</th>
                                <td>Robotics Software Engineer</td>
                                <td>Matcha KitKat</td>
                                <td>Cần Thơ</td>
                            </tr>

                            <tr>
                                <th>Thanh Ngân</th>
                                <td>Cybersecurity Specialist</td>
                                <td>Popcorn</td>
                                <td>Vĩnh Long</td>
                            </tr>

                            <tr>
                                <th>Bảo Ngọc</th>
                                <td>Pentest</td>
                                <td>Chocolate</td>
                                <td>Sóc Trăng</td>
                            </tr>

                            <tr>
                                <th>Triều Vĩ</th>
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
<<<<<<< HEAD
                <p>Our team acknowledge <strong><u>Aboriginal and Torres Strait Islander peoples</u></strong> as the First Peoples of Australia and recognise their continuing connections to Country, culture, and community. We pay our respects to Elders past and present.</p>
=======
                <p>Our team acknowledge Aboriginal and Torres Strait Islander peoples as the First Peoples of Australia and recognise their continuing connections to Country, culture, and community. We pay our respects to Elders past and present.</p>
>>>>>>> 6ab2bd2eb3ecf469bdaaf2ae0c489214d61c2c0f
                <h3>Why this matters</h3>
                <p>As students working on a project in an Australian educational context, we include this acknowledgement to express respect for the histories, cultures, and continuing contributions of Aboriginal and Torres Strait Islander peoples.</p>
            </div>
        </section>
    </main>

    <!-- Shared footer (footer.inc also closes </body> and </html>) -->
<?php include 'footer.inc'; ?>