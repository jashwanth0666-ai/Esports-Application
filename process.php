<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

function safe($key) {
    return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key])) : "";
}

$fullname = safe("fullname");
$email    = safe("email");
$phone    = safe("phone");
$gender   = safe("gender");
$course   = safe("course");
$college  = safe("college");
$dob      = safe("dob");
$address  = safe("address");

$gamertag = safe("gamertag");
$favgame  = safe("favgame");
$platform = safe("platform");
$skill    = safe("skill");
$hours    = safe("hours");
$gamerole = safe("gamerole");
$esports  = isset($_POST["esports"]) ? "Yes" : "No";

$agree    = isset($_POST["agree"]) ? "Yes" : "No";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Gamer Application Submitted</title>
  <link rel="stylesheet" href="style.css" />
  <!-- jQuery if script.js uses it -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js" defer></script>
</head>
<body>
  <header class="main-header">
    <h1>Gamer Student Application - Submitted ✅</h1>
    <p class="subtitle">Below are your personal & gamer profile details.</p>
  </header>

  <main class="content">
    <section class="card">
      <h2>Personal Details</h2>
      <table class="result-table">
        <tr>
          <th>Full Name</th>
          <td><?php echo $fullname; ?></td>
        </tr>
        <tr>
          <th>Email</th>
          <td><?php echo $email; ?></td>
        </tr>
        <tr>
          <th>Mobile Number</th>
          <td><?php echo $phone; ?></td>
        </tr>
        <tr>
          <th>Gender</th>
          <td><?php echo $gender; ?></td>
        </tr>
        <tr>
          <th>Date of Birth</th>
          <td><?php echo $dob; ?></td>
        </tr>
        <tr>
          <th>Course / Program</th>
          <td><?php echo $course; ?></td>
        </tr>
        <tr>
          <th>College / Institute</th>
          <td><?php echo $college; ?></td>
        </tr>
        <tr>
          <th>Address</th>
          <td><?php echo nl2br($address); ?></td>
        </tr>
      </table>

      <br />

      <h2>Gamer Profile</h2>
      <table class="result-table">
        <tr>
          <th>Gamer Tag</th>
          <td><?php echo $gamertag; ?></td>
        </tr>
        <tr>
          <th>Favourite Game</th>
          <td><?php echo $favgame; ?></td>
        </tr>
        <tr>
          <th>Primary Platform</th>
          <td><?php echo $platform; ?></td>
        </tr>
        <tr>
          <th>Skill Level</th>
          <td><?php echo $skill; ?></td>
        </tr>
        <tr>
          <th>Gaming Hours / Week</th>
          <td><?php echo $hours !== "" ? $hours . " hours" : "Not specified"; ?></td>
        </tr>
        <tr>
          <th>Preferred Team Role</th>
          <td><?php echo $gamerole ?: "Not specified"; ?></td>
        </tr>
        <tr>
          <th>Interested in Esports?</th>
          <td><?php echo $esports; ?></td>
        </tr>
        <tr>
          <th>Information Confirmed</th>
          <td><?php echo $agree; ?></td>
        </tr>
      </table>

      <div class="btn-row" style="margin-top: 18px;">
        <button type="button" class="btn primary" id="printBtn">Print Application</button>
        <a href="index.html" class="btn secondary">Back to Form</a>
      </div>
    </section>
  </main>

  <footer class="pro-footer">
    <div class="footer-container">
      <p class="footer-name">Your Name</p>
      <p class="footer-course">B.Tech Computer Science Engineering</p>
      <p class="footer-college">MIT Kundapura</p>

      <p class="footer-copy">
        © 2025 Your Name. All Rights Reserved.
      </p>
    </div>
  </footer>
</body>
</html>
