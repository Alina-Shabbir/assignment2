<?php
$errors = [];
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = trim($_POST["name"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $course = $_POST["course"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $skills = $_POST["skills"] ?? [];   // checkboxes come as an array

    if ($name == "") $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if ($course == "") $errors[] = "Select a course.";
    if ($gender == "") $errors[] = "Select a gender.";
    if (empty($skills)) $errors[] = "Select at least one skill.";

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
  <?php foreach ($errors as $error) echo "<span class='error'>$error</span>"; ?>
  <form method="POST" action="">
    <label>Student Name <input type="text" name="name"></label>
    <label>Email <input type="text" name="email"></label>
    <label>Course
      <select name="course">
        <option value="">-- Select --</option>
        <option>Python</option>
        <option>Web Development</option>
        <option>AI</option>
      </select>
    </label>
    <p>Gender:
      <label class="inline"><input type="radio" name="gender" value="Male"> Male</label>
      <label class="inline"><input type="radio" name="gender" value="Female"> Female</label>
    </p>
    <p>Skills:
      <label class="inline"><input type="checkbox" name="skills[]" value="HTML"> HTML</label>
      <label class="inline"><input type="checkbox" name="skills[]" value="CSS"> CSS</label>
      <label class="inline"><input type="checkbox" name="skills[]" value="JavaScript"> JavaScript</label>
    </p>
    <button type="submit">Register</button>
  </form>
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
