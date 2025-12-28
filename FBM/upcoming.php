<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';

$today = date('Y-m-d');
$res = $conn->query("
SELECT date_of_match, time, winner
FROM match_table
WHERE date_of_match > '$today'
ORDER BY date_of_match ASC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Upcoming Matches</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h2>🗓 Upcoming Matches</h2>

<table>
<tr><th>Date</th><th>Time</th><th>Expected Winner</th></tr>

<?php
if ($res->num_rows == 0) {
    echo "<tr><td colspan='3'>No upcoming matches</td></tr>";
}
while ($r = $res->fetch_assoc()):
?>
<tr>
<td><?= $r['date_of_match'] ?></td>
<td><?= $r['time'] ?></td>
<td><?= $r['winner'] ?></td>
</tr>
<?php endwhile; ?>

</table>
<footer><a href="index.php">⬅ Back</a></footer>
</div>

</body>
</html>
