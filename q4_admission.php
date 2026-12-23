<?php
session_start();   // keeps the students array between requests
if (!isset($_SESSION["students"])) $_SESSION["students"] = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student = [];
    foreach (["name", "father", "email", "phone", "dob", "gender", "program", "address"] as $field) {
        $student[$field] = trim($_POST[$field] ?? "");
        if ($student[$field] == "") $errors[] = ucfirst($field) . " is required.";
    }
    if (empty($errors)) {
        $_SESSION["students"][] = $student;          // store in PHP array
        header("Location: " . $_SERVER["PHP_SELF"]); // avoids duplicate on refresh
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Admission Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
  <h2>Student Admission Form</h2>
  <?php foreach ($errors as $error) echo "<span class='error'>$error</span>"; ?>
  <form id="admissionForm" method="POST" action="" novalidate>
    <label>Student Name <input type="text" name="name" id="name"></label>
    <span class="error" id="nameError"></span>
    <label>Father Name <input type="text" name="father" id="father"></label>
    <span class="error" id="fatherError"></span>
    <label>Email <input type="text" name="email" id="email"></label>
    <span class="error" id="emailError"></span>
    <label>Phone (11 digits) <input type="text" name="phone" id="phone"></label>
    <span class="error" id="phoneError"></span>
    <label>Date of Birth <input type="date" name="dob" id="dob"></label>
    <span class="error" id="dobError"></span>
    <label>Gender
      <select name="gender" id="gender">
        <option value="">-- Select --</option><option>Male</option><option>Female</option>
      </select>
    </label>
    <span class="error" id="genderError"></span>
    <label>Program
      <select name="program" id="program">
        <option value="">-- Select --</option><option>BSCS</option><option>BSSE</option><option>BSIT</option>
      </select>
    </label>
    <span class="error" id="programError"></span>
    <label>Address <textarea name="address" id="address"></textarea></label>
    <span class="error" id="addressError"></span>
    <button type="submit">Submit Application</button>
  </form>
</div>

<?php if (!empty($_SESSION["students"])): ?>
<div class="box wide">
  <h2>Submitted Students</h2>
  <table>
    <tr><th>#</th><th>Name</th><th>Father</th><th>Email</th><th>Phone</th><th>DOB</th><th>Gender</th><th>Program</th><th>Address</th></tr>
    <?php foreach ($_SESSION["students"] as $i => $s): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <?php foreach ($s as $value): ?><td><?= htmlspecialchars($value) ?></td><?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php endif; ?>

<script>
document.getElementById("admissionForm").addEventListener("submit", function (e) {
  var valid = true;
  var ids = ["name", "father", "email", "phone", "dob", "gender", "program", "address"];

  ids.forEach(function (id) {
    var value = document.getElementById(id).value.trim();
    var message = "";
    if (value === "") message = "This field is required.";
    else if (id === "email" && !/^\S+@\S+\.\S+$/.test(value)) message = "Enter a valid email.";
    else if (id === "phone" && !/^\d{11}$/.test(value)) message = "Phone must be 11 digits.";

    document.getElementById(id + "Error").textContent = message;
    if (message !== "") valid = false;
  });

  if (!valid) e.preventDefault(); // send to PHP only when everything is correct
});
</script>
</body>
</html>
