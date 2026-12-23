<?php
// Indexed array of five students' marks
$marks = [78, 85, 62, 90, 74];

$total = 0;
foreach ($marks as $mark) {
    $total += $mark;
}
$average = $total / count($marks);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Marks</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
  <h2>Student Marks</h2>
 <p class="note">Marks of five students stored in an indexed array.</p>
  <table>
    <tr><th>Student</th><th>Marks</th></tr>
    <?php for ($i = 0; $i < count($marks); $i++): ?>
    <tr><td>Student <?= $i + 1 ?></td><td><?= $marks[$i] ?></td></tr>
    <?php endfor; ?>
  </table>
  <p class="success">Total Marks: <?= $total ?></p>
  <p class="success">Average Marks: <?= $average ?></p>
  <a class="back" href="index.html">Back to home</a>
</div>
</body>
</html>
