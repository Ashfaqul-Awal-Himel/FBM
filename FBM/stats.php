<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';

$data = $conn->query("
SELECT winner, COUNT(*) AS wins 
FROM match_table 
GROUP BY winner 
ORDER BY wins DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Match Statistics</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h2>📈 Match Win Statistics</h2>

<table>
<tr><th>Team</th><th>Wins</th></tr>
<?php while($r=$data->fetch_assoc()): ?>
<tr>
<td><?= $r['winner'] ?></td>
<td><?= $r['wins'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<footer><a href="index.php">⬅ Back</a></footer>
</div>
</body>
</html>
