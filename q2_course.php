<?php
$errors = [];
$submitted = false;
$name = $email = $course = $gender = "";
$skills = [];

// shows the message under a field
function showError($errors, $field) {
    echo "<span class='error'>" . ($errors[$field] ?? "") . "</span>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = trim($_POST["name"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $course = $_POST["course"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $skills = $_POST["skills"] ?? [];   // checkboxes come as an array

    if ($name == "") $errors["name"] = "Please enter your name.";
    if ($email == "") $errors["email"] = "Please enter your email.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Please enter a valid email.";
    if ($course == "") $errors["course"] = "Please select a course.";
    if ($gender == "") $errors["gender"] = "Please select a gender.";
    if (empty($skills)) $errors["skills"] = "Please select at least one skill.";

    $submitted = empty($errors);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Course Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
  <h2>Online Course Registration</h2>
  <p class="note">Fields marked <span class="req">*</span> are required.</p>
  <form method="POST" action="" novalidate>
    <label>Student Name <span class="req">*</span>
      <input type="text" name="name" placeholder="Enter your full name" value="<?= htmlspecialchars($name) ?>">
    </label>
    <?php showError($errors, "name"); ?>

    <label>Email <span class="req">*</span>
      <input type="text" name="email" placeholder="example@gmail.com" value="<?= htmlspecialchars($email) ?>">
    </label>
    <?php showError($errors, "email"); ?>

    <label>Course <span class="req">*</span>
      <select name="course">
        <option value="">-- Select a course --</option>
        <?php foreach (["Python", "Web Development", "AI"] as $c): ?>
        <option <?= $course == $c ? "selected" : "" ?>><?= $c ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <?php showError($errors, "course"); ?>

    <div class="group">Gender <span class="req">*</span><br>
      <?php foreach (["Male", "Female"] as $g): ?>
      <label class="inline"><input type="radio" name="gender" value="<?= $g ?>" <?= $gender == $g ? "checked" : "" ?>> <?= $g ?></label>
      <?php endforeach; ?>
    </div>
    <?php showError($errors, "gender"); ?>

    <div class="group">Skills <span class="req">*</span><br>
      <?php foreach (["HTML", "CSS", "JavaScript"] as $skill): ?>
      <label class="inline"><input type="checkbox" name="skills[]" value="<?= $skill ?>" <?= in_array($skill, $skills) ? "checked" : "" ?>> <?= $skill ?></label>
      <?php endforeach; ?>
    </div>
    <?php showError($errors, "skills"); ?>

    <button type="submit">Register</button>
  </form>
  <a class="back" href="index.html">Back to home</a>
</div>

<?php if ($submitted): ?>
<div class="box">
  <h2>Registration Summary</h2>
  <table>
    <tr><th>Student Name</th><td><?= htmlspecialchars($name) ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
    <tr><th>Course</th><td><?= htmlspecialchars($course) ?></td></tr>
    <tr><th>Gender</th><td><?= htmlspecialchars($gender) ?></td></tr>
    <tr><th>Skills</th><td><?= htmlspecialchars(implode(", ", $skills)) ?></td></tr>
  </table>
</div>
<?php endif; ?>
</body>
</html>
