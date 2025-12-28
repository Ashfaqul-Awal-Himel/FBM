<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';

$res = $conn->query("
SELECT winner AS team, COUNT(*) AS matches_played
FROM match_table
GROUP BY winner
ORDER BY matches_played DESC
LIMIT 1
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Most Active Team</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h2>⭐ Most Active Team</h2>

<table>
<tr><th>Team</th><th>Matches Played</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= $r['team'] ?></td>
<td><?= $r['matches_played'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<footer><a href="index.php">⬅ Back</a></footer>
</div>
</body>
</html>
