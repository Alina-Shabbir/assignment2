<?php
session_start();   // keeps the students array between requests
if (!isset($_SESSION["students"])) $_SESSION["students"] = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student = [];
    foreach (["name", "father", "email", "phone", "dob", "gender", "program", "address"] as $field) {
        $student[$field] = trim($_POST[$field] ?? "");
        if ($student[$field] == "") $errors[$field] = "This field is required.";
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
  <p class="note">Fields marked <span class="req">*</span> are required.</p>
  <form id="admissionForm" method="POST" action="" novalidate>
    <label>Student Name <span class="req">*</span> <input type="text" name="name" id="name" placeholder="Enter student name"></label>
    <span class="error" id="nameError"><?= $errors["name"] ?? "" ?></span>
    <label>Father Name <span class="req">*</span> <input type="text" name="father" id="father" placeholder="Enter father name"></label>
    <span class="error" id="fatherError"><?= $errors["father"] ?? "" ?></span>
    <label>Email <span class="req">*</span> <input type="text" name="email" id="email" placeholder="example@gmail.com"></label>
    <span class="error" id="emailError"><?= $errors["email"] ?? "" ?></span>
    <label>Phone (11 digits) <span class="req">*</span> <input type="text" name="phone" id="phone" placeholder="03001234567"></label>
    <span class="error" id="phoneError"><?= $errors["phone"] ?? "" ?></span>
    <label>Date of Birth <span class="req">*</span> <input type="date" name="dob" id="dob"></label>
    <span class="error" id="dobError"><?= $errors["dob"] ?? "" ?></span>
    <label>Gender <span class="req">*</span>
      <select name="gender" id="gender">
        <option value="">-- Select --</option><option>Male</option><option>Female</option>
      </select>
    </label>
    <span class="error" id="genderError"><?= $errors["gender"] ?? "" ?></span>
    <label>Program <span class="req">*</span>
      <select name="program" id="program">
        <option value="">-- Select --</option><option>BSCS</option><option>BSSE</option><option>BSIT</option>
      </select>
    </label>
    <span class="error" id="programError"><?= $errors["program"] ?? "" ?></span>
    <label>Address <span class="req">*</span> <textarea name="address" id="address" placeholder="House no, street, city"></textarea></label>
    <span class="error" id="addressError"><?= $errors["address"] ?? "" ?></span>
    <button type="submit">Submit Application</button>
  </form>
  <a class="back" href="index.html">Back to home</a>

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
    document.getElementById(id).classList.toggle("invalid", message !== "");
    if (message !== "") valid = false;
  });

  if (!valid) e.preventDefault(); // send to PHP only when everything is correct
});
</script>
</body>
</html>
