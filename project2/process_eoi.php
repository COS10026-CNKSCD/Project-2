<?php
// file name: process_eoi.php
// created: 25/11/2026
// last modified: 05/12/2026
// description: validating the Apply Form and save an EOI to database

// 1. Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: apply.php");
    exit();
}

// Start a session to retain submitted form data
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Page configuration
$page_title = "Application Result | G03 Clean Energy";
$page_description = "View the result of your job application.";
$page_keywords = "G03 Clean Energy, job application, application result";
$page_css = ["process_eoi.css"];

// ---------------------------------------------------------------------------------------------------
// 2. Create a function to clean user input
function clean_input($data) {
    if (!is_string($data)) {
        return "";}

    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// ---------------------------------------------------------------------------------------------------
// 3. Get form data
// 3.1 Job reference num
if (isset($_POST["jobRef"])) {
    $jobRef = clean_input($_POST["jobRef"]);
} else {$jobRef = "";}

// 3.2. First Name
if (isset($_POST["firstName"])) {
    $firstName = clean_input($_POST["firstName"]);
} else {$firstName = "";}

// 3.3. Last Name
if (isset($_POST["lastName"])) {
    $lastName = clean_input($_POST["lastName"]);
} else {$lastName = "";}

// 3.4. Date of Birth
if (isset($_POST["dob"])) {
    $dob = clean_input($_POST["dob"]);
} else {$dob = "";}

// 3.5. Gender
if (isset($_POST["gender"])) {
    $gender = clean_input($_POST["gender"]);
} else {$gender = "";}

// 3.6. Street Address
if (isset($_POST["address"])) {
    $address = clean_input($_POST["address"]);
} else {$address = "";}

// 3.7. Suburb
if (isset($_POST["suburb"])) {
    $suburb = clean_input($_POST["suburb"]);
} else {$suburb = "";}

// 3.8. State
if (isset($_POST["state"])) {
    $state = clean_input($_POST["state"]);
} else {$state = "";}

// 3.9. Postcode
if (isset($_POST["postcode"])) {
    $postcode = clean_input($_POST["postcode"]);
} else {$postcode = "";}

// 3.10. Email
if (isset($_POST["email"])) {
    $email = clean_input($_POST["email"]);
} else {$email = "";}

// 3.11. Phone Number
if (isset($_POST["phone"])) {
    $phone = clean_input($_POST["phone"]);
} else {$phone = "";}

// 3.12. Skills
if (isset($_POST["skills"])) {
    $skills = $_POST["skills"];
} else {$skills = array();}

// 3.13. Other Skills
if (isset($_POST["otherSkills"])) {
    $otherSkills = clean_input($_POST["otherSkills"]);
} else {$otherSkills = "";}

// ---------------------------------------------------------------------------------------------------
// 4. Validate form data
$errors = array(); #This array is used to store validation errors

// 4.1. Job Reference Num
if (empty($jobRef)) {
    $errors[] = "Job reference number is required.";
} else if (!preg_match("/^[a-zA-Z0-9]{5}$/D", $jobRef)) {
    $errors[] = "Job reference number must contain exactly 5 letters or numbers.";}

// 4.2. First Name
if (empty($firstName)) {
    $errors[] = "First name is required.";
} else if (!preg_match("/^[A-Za-z]{1,20}$/D", $firstName)) {
    $errors[] = "First name must contain only letters and be no longer than 20 characters.";}

// 4.3. Last Name
if (empty($lastName)) {
    $errors[] = "Last name is required.";
} else if (!preg_match("/^[A-Za-z]{1,20}$/D", $lastName)) {
    $errors[] = "Last name must contain only letters and be no longer than 20 characters.";}

// 4.4. Date of Birth
$validDate = "";

if (empty($dob)) {
    $errors[] = "Date of birth is required.";
} else if (!preg_match("/^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[012])\/(19|20)\d\d$/D", $dob)) {
    $errors[] = "Date of birth must be in dd/mm/yyyy format.";
} else {
    $dateParts = explode("/", $dob);

    $day = $dateParts[0];
    $month = $dateParts[1];
    $year = $dateParts[2];

    if (!checkdate((int)$month, (int)$day, (int)$year)) {
        $errors[] = "Date of birth is not a valid date.";
    } else {
        $validDate = $year . "-" . $month . "-" . $day;

        if ($validDate > date("Y-m-d")) {
            $errors[] = "Date of birth cannot be in the future.";}
    }
}

// 4.5. Gender
$validGenders = array(
    "male",
    "female",
    "nonbinary",
    "prefer_not_to_say"
);

if (empty($gender)) {
    $errors[] = "Please select your gender.";
} else if (!in_array($gender, $validGenders, true)) {
    $errors[] = "Invalid gender selection.";
}

// 4.6. Street Address
if ($address == "") {
    $errors[] = "Street address is required.";
} else if (strlen($address) > 40) {
    $errors[] = "Street address must not exceed 40 characters.";}

// 4.7. Suburb
if ($suburb == "") {
    $errors[] = "Suburb is required.";
} else if (strlen($suburb) > 40) {
    $errors[] = "Suburb must not exceed 40 characters.";}

// 4.8. State
$validStates = array(
    "VIC", "NSW", "QLD", "NT",
    "WA", "SA", "TAS", "ACT"
);

if (empty($state)) {
    $errors[] = "Please select your state.";
} else if (!in_array($state, $validStates, true)) {
    $errors[] = "Invalid state selection.";}

// 4.9. Postcode
if ($postcode == "") {
    $errors[] = "Postcode is required.";
} else if (!preg_match("/^[0-9]{4}$/D", $postcode)) {
    $errors[] = "Postcode must contain exactly 4 digits.";
}

// 4.10. Validate Email
if (empty($email)) {
    $errors[] = "Email is required.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
} else if (strlen($email) > 100) {
    $errors[] = "Email must not exceed 100 characters.";}

// 4.11. Phone Number
if ($phone == "") {
    $errors[] = "Phone number is required.";
} else if (!preg_match("/^[0-9]{8,12}$/D", $phone)) {
    $errors[] = "Phone number must contain 8 to 12 digits.";}

// 4.12. Validate Skills
$validSkills = array("HTML", "CSS", "JavaScript", "PHP");
$selectedSkills = array();

if (!is_array($skills)) {
    $errors[] = "Invalid skills selection.";
} else {
    foreach ($skills as $skill) {
        if (in_array($skill, $validSkills, true)) {
            if (!in_array($skill, $selectedSkills, true)) {
                $selectedSkills[] = $skill;}
        } else {
            $errors[] = "Invalid skill selected.";}
    }
}

// 4.13. Validate Other Skills
if (isset($_POST["otherSkills"]) && !is_string($_POST["otherSkills"])) {
    $errors[] = "Invalid other skills input.";
} else if (strlen($otherSkills) > 60000) {
    $errors[] = "Other skills input is too long.";}

// 4.14. Check if the job reference exists in the database
if (empty($errors)) {
    // Connect to the database
    require_once "settings.php";

    $query = "SELECT job_reference FROM jobs WHERE job_reference = ?";
    $checkJob = $conn->prepare($query);

    if (!$checkJob) {
        $errors[] = "Unable to prepare the job reference query.";

    } else if (!$checkJob->bind_param("s", $jobRef)) {
        $errors[] = "Unable to bind the job reference.";

    } else if (!$checkJob->execute()) {
        $errors[] = "Unable to execute the job reference query.";

    } else if (!$checkJob->store_result()) {
        $errors[] = "Unable to retrieve the query result.";
    
    } else if ($checkJob->num_rows == 0) {
        $errors[] = "Job reference number does not exist.";
    }
    if ($checkJob) {
        $checkJob->close();
    }
}

// ---------------------------------------------------------------------------------------------------
// 5. Check and display validation errors
if (!empty($errors)) {
    // Temporarily store submitted form data in the session
    $_SESSION["eoi_form_data"] = array(
        "jobRef" => $jobRef,
        "firstName" => $firstName,
        "lastName" => $lastName,
        "dob" => $dob,
        "gender" => $gender,
        "address" => $address,
        "suburb" => $suburb,
        "state" => $state,
        "postcode" => $postcode,
        "email" => $email,
        "phone" => $phone,
        "skills" => $selectedSkills,
        "otherSkills" => $otherSkills
    );

    // Include shared page components
    include 'header.inc';
    include 'nav.inc';
    ?>

    <main class="result-container">
        <section class="result-card failed-card">

            <h1>Application Failed</h1>
            <p>Please correct the following errors:</p>

            <!-- Display validation errors -->
            <ul class="error-list">
                <?php
                foreach ($errors as $error) {echo "<li>" . htmlspecialchars($error) . "</li>";}
                ?>
            </ul>

            <!-- Return to the Apply form -->
            <a href="apply.php" class="return-button">Return to Application Form</a>
        </section>
    </main>

    <?php
    // Include the shared footer
    include 'footer.inc';

    if (isset($conn)) {
        mysqli_close($conn);
    }

    // Stop processing invalid application data
    exit();
}

// ---------------------------------------------------------------------------------------------------
// 7. Create the EOI table if it does not exist
$createTable = "CREATE TABLE IF NOT EXISTS eoi (
    EOInumber INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    job_reference VARCHAR(5) NOT NULL,
    first_name VARCHAR(20) NOT NULL,
    last_name VARCHAR(20) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(30) NOT NULL,
    address VARCHAR(40) NOT NULL,
    suburb VARCHAR(40) NOT NULL,
    state CHAR(3) NOT NULL,
    postcode CHAR(4) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    -- skills VARCHAR(255) DEFAULT NULL,
    other_skills TEXT DEFAULT NULL,
    status ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci";

$result = mysqli_query($conn, $createTable);

if (!$result) {
    echo "<p>Unable to create the EOI table.</p>";
    mysqli_close($conn);
    exit();
}

// Create the EOI skills table if it does not exist
$createSkillsTable = "CREATE TABLE IF NOT EXISTS eoi_skills (
    EOInumber INT NOT NULL,
    skill VARCHAR(20) NOT NULL,
    PRIMARY KEY (EOInumber, skill),
    FOREIGN KEY (EOInumber)
        REFERENCES eoi(EOInumber)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci";

$result = mysqli_query($conn, $createSkillsTable);

if (!$result) {
    echo "<p>Unable to create the EOI skills table.</p>";
    mysqli_close($conn);
    exit();
}

// ---------------------------------------------------------------------------------------------------
// 8. Insert application data using prepared statements
// 8.1. Create the SQL INSERT query
$sql = "INSERT INTO eoi (
    job_reference,
    first_name,
    last_name,
    date_of_birth,
    gender,
    address,
    suburb,
    state,
    postcode,
    email,
    phone,
    other_skills
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// 8.2. Prepare the SQL statement
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "<p>Unable to prepare the SQL statement.</p>";
    mysqli_close($conn);
    exit();
}

// 8.3. Bind form data to the placeholders
$bindResult = $stmt->bind_param(
    "ssssssssssss",
    $jobRef,
    $firstName,
    $lastName,
    $validDate,
    $gender,
    $address,
    $suburb,
    $state,
    $postcode,
    $email,
    $phone,
    $otherSkills
);

if (!$bindResult) {
    echo "<p>Unable to bind application data.</p>";
    $stmt->close();
    mysqli_close($conn);
    exit();
}

// Start a database transaction
if (!mysqli_begin_transaction($conn)) {
    echo "<p>Unable to start the transaction.</p>";
    $stmt->close();
    mysqli_close($conn);
    exit();
}

// 8.4. Execute the EOI INSERT statement
$result = $stmt->execute();

if (!$result) {
    mysqli_rollback($conn);

    echo "<p>Unable to save your application.</p>";
    $stmt->close();
    mysqli_close($conn);
    exit();
}

// 9. Get the automatically generated EOI number
$eoiNumber = mysqli_insert_id($conn);

// 9.1. Insert selected skills into the eoi_skills table
$saved = true;

if (!empty($selectedSkills)) {

    $skillQuery = "INSERT INTO eoi_skills (EOInumber, skill)
                   VALUES (?, ?)";

    $skillStmt = $conn->prepare($skillQuery);

    if (!$skillStmt) {
        $saved = false;

    } else {
        foreach ($selectedSkills as $skill) {
            if (!$skillStmt->bind_param("is", $eoiNumber, $skill)) {
                $saved = false;
                break;
            } else if (!$skillStmt->execute()) {
                $saved = false;
                break;
            }
        }
        $skillStmt->close();
    }
}

// 9.2. Commit the transaction if all inserts succeeded
if ($saved) {
    $saved = mysqli_commit($conn);
}

// Roll back the transaction if an operation failed
if (!$saved) {
    mysqli_rollback($conn);

    echo "<p>Unable to save your application.</p>";
    $stmt->close();
    mysqli_close($conn);
    exit();
}

// Clear stored form data after successful submission
unset($_SESSION["eoi_form_data"]);

// ---------------------------------------------------------------------------------------------------
// 10. Display application confirmation
include 'header.inc';
include 'nav.inc';
?>

<main class="result-container">
    <section class="result-card success-card">

        <h1>Application Successful</h1>
        <p>Thank you for submitting your application.</p>

        <!-- Display the automatically generated EOI number -->
        <div class="eoi-number">
            <p>Your EOI number is:</p>

            <strong>
                <?php echo htmlspecialchars((string)$eoiNumber); ?>
            </strong>
        </div>

        <!-- Display application details -->
        <div class="application-details">
            <p>
                <strong>Job Reference:</strong>
                <?php echo htmlspecialchars($jobRef); ?>
            </p>

            <p>
                <strong>Applicant Name:</strong>
                <?php echo htmlspecialchars($firstName) . " " .
                           htmlspecialchars($lastName); ?>
            </p>

            <p>
                <strong>Application Status:</strong>
                <span class="application-status">New</span>
            </p>
        </div>

        <!-- Return to the application form -->
        <a href="apply.php" class="return-button">
            Return to Application Form
        </a>
    </section>
</main>

<?php
// Include the shared footer
include 'footer.inc';

// ---------------------------------------------------------------------------------------------------
// 11. Close the statement and database connection
$stmt->close();
mysqli_close($conn);

?>