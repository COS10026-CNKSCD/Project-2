<?php

// Start a session to restore previous form data
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear stored form data when the Reset button is clicked
if (isset($_POST["reset"])) {
    unset($_SESSION["eoi_form_data"]);
    header("Location: apply.php");
    exit();
}

// Restore the previous form data
if (isset($_SESSION["eoi_form_data"])) {
    $oldData = $_SESSION["eoi_form_data"];
} else {
    $oldData = array();
}

// Page configuration
$page_title = "Apply | G03 Clean Energy";
$page_description = "Apply for job opportunities by completing our online job application form.";
$page_keywords = "G03 Clean Energy, job application, employment, careers, renewable energy";
$page_css = ["apply.css"];

// Embedded CSS for this page
$extra_head = '
    <style>
        * {
            font-family: "Trebuchet MS", sans-serif;
        }
    </style>';

// Include the shared page header
include 'header.inc';

// Include the shared navigation bar
include 'nav.inc';
?> 

        
    <section class="theme">
      <img src="./images/logo.jpg" alt="Company Logo" width="200">

      <h1 id="applytitle">Job Application Form</h1>
      
      <form action="process_eoi.php" method="post" novalidate="novalidate">

        <!-- Privacy notice: explaining why or how the data will be used (DOB, gender, home address, phone) -->
        <div class="privacy-notice">
          <p><strong>Privacy Notice</strong></p>
          <p>This form is part of a university web development project and is used for educational and testing purposes only.</p>

          <p>Your name, date of birth, gender, address, contact details, and skills are collected to demonstrate how a job application form processes and stores information.</p>
          <p>When submitted, your information will be processed by PHP and stored in a project database for testing purposes. However, this form is not used for real recruitment.</p>

          <p>Please do not enter real or sensitive personal information!</p>
        </div>
        
        <!-- 1. Position Vacancy -->
        <fieldset>
          <legend>Position Vacancy</legend>
          <p>
            <label for="jobRef">Job Reference Number:</label><br>
            <input type="text" name="jobRef" id="jobRef" placeholder="e.g. AB123" value="<?php echo htmlspecialchars($oldData["jobRef"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>
        </fieldset>

        <!-- 2. Personal Information -->
        <fieldset>
          <legend>Personal Information</legend>

          <p>
            <label for="firstName">First Name:</label><br>
            <input type="text" name="firstName" id="firstName" value="<?php echo htmlspecialchars($oldData["firstName"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>

          <p>
            <label for="lastName">Last Name:</label><br>
            <input type="text" name="lastName" id="lastName" value="<?php echo htmlspecialchars($oldData["lastName"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>

          <p>
            <label for="dob">Date of Birth (dd/mm/yyyy):</label><br>
            <input type="text" name="dob" id="dob" placeholder="dd/mm/yyyy" value="<?php echo htmlspecialchars($oldData["dob"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>

          <!-- Gender Fieldset inside Personal Info -->
          <fieldset>
            <legend>Gender</legend>
            <label><input type="radio" name="gender" value="male" <?php if (($oldData["gender"] ?? "") === "male") echo "checked"; ?>> Male</label><br>
            <label><input type="radio" name="gender" value="female" <?php if (($oldData["gender"] ?? "") === "female") echo "checked"; ?>> Female</label><br>
            <label><input type="radio" name="gender" value="nonbinary" <?php if (($oldData["gender"] ?? "") === "nonbinary") echo "checked"; ?>> Non-binary</label><br>
            <label><input type="radio" name="gender" value="prefer_not_to_say" <?php if (($oldData["gender"] ?? "") === "prefer_not_to_say") echo "checked"; ?>> Prefer not to say</label>
          </fieldset>
        </fieldset>

        <!-- 3. Contact & Address Details -->
        <fieldset>
          <legend>Contact & Address Details</legend>

          <p>
            <label for="address">Street Address:</label><br>
            <input type="text" name="address" id="address" value="<?php echo htmlspecialchars($oldData["address"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>

          <p>
            <label for="suburb">Suburb/Town:</label><br>
            <input type="text" name="suburb" id="suburb" value="<?php echo htmlspecialchars($oldData["suburb"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>

          <p>
            <label for="state">State:</label><br>
            <select name="state" id="state">
              <option style="display:none" value="" disabled <?php if (($oldData["state"] ?? "") === "") echo "selected"; ?>>Select State</option>
              <option value="VIC" <?php if (($oldData["state"] ?? "") === "VIC") echo "selected"; ?>>VIC</option>
              <option value="NSW" <?php if (($oldData["state"] ?? "") === "NSW") echo "selected"; ?>>NSW</option>
              <option value="QLD" <?php if (($oldData["state"] ?? "") === "QLD") echo "selected"; ?>>QLD</option>
              <option value="NT" <?php if (($oldData["state"] ?? "") === "NT") echo "selected"; ?>>NT</option>
              <option value="WA" <?php if (($oldData["state"] ?? "") === "WA") echo "selected"; ?>>WA</option>
              <option value="SA" <?php if (($oldData["state"] ?? "") === "SA") echo "selected"; ?>>SA</option>
              <option value="TAS" <?php if (($oldData["state"] ?? "") === "TAS") echo "selected"; ?>>TAS</option>
              <option value="ACT" <?php if (($oldData["state"] ?? "") === "ACT") echo "selected"; ?>>ACT</option>
            </select>
          </p>

          <p>
            <label for="postcode">Postcode:</label><br>
            <input type="text" name="postcode" id="postcode" placeholder="3000" value="<?php echo htmlspecialchars($oldData["postcode"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>

          <p>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($oldData["email"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>

          <p>
            <label for="phone">Phone Number:</label><br>
            <input type="tel" name="phone" id="phone" 
                   placeholder="0412345678"
                   inputmode="numeric"
                   title="Please enter 8 to 12 digits without spaces or hyphens."
                   value="<?php echo htmlspecialchars($oldData["phone"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
          </p>
        </fieldset>

        <!-- 4. Skills & Qualifications -->
        <fieldset>
          <legend>Skills & Qualifications</legend>

          <fieldset>
            <legend>Skill List</legend>
            <label><input type="checkbox" name="skills[]" value="HTML" <?php if (in_array("HTML", $oldData["skills"] ?? array(), true)) echo "checked"; ?>> HTML</label><br>
            <label><input type="checkbox" name="skills[]" value="CSS" <?php if (in_array("CSS", $oldData["skills"] ?? array(), true)) echo "checked"; ?>> CSS</label><br>
            <label><input type="checkbox" name="skills[]" value="JavaScript" <?php if (in_array("JavaScript", $oldData["skills"] ?? array(), true)) echo "checked"; ?>> JavaScript</label><br>
            <label><input type="checkbox" name="skills[]" value="PHP" <?php if (in_array("PHP", $oldData["skills"] ?? array(), true)) echo "checked"; ?>> PHP</label>
          </fieldset>

          <p>
            <label for="otherSkills">Other Skills:</label><br>
            <textarea name="otherSkills" id="otherSkills" rows="4" cols="40"><?php echo htmlspecialchars($oldData["otherSkills"] ?? "", ENT_QUOTES, "UTF-8"); ?></textarea>
          </p>
        </fieldset>

        <!-- Submit & Reset Buttons -->
        <p>
          <input type="submit" value="Apply">
          <input type="submit" name="reset" value="Reset" formaction="apply.php">
        </p>

      </form>

    </section>

<?php
// Include the shared footer
include 'footer.inc';
?>