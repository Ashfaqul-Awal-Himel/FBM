<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';

$teams = $conn->query("
SELECT t.name, 
COUNT(m.match_id) AS matches_played
FROM team t
LEFT JOIN match_table m 
ON t.name = m.winner
GROUP BY t.name
ORDER BY matches_played DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Team Performance</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h2>🏟 Team Performance</h2>

<table>
<tr><th>Team</th><th>Matches Won</th></tr>
<?php while($r=$teams->fetch_assoc()): ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['matches_played'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<footer><a href="index.php">⬅ Back</a></footer>
</div>
</body>
</html>
