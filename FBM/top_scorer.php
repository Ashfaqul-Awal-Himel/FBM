<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';

$res = $conn->query("
SELECT p.name, g.goals
FROM goal g
JOIN player p ON g.player_id = p.player_id
ORDER BY g.goals DESC
LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Top Scorers</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h2>🧑‍💼 Top Scorers</h2>

<table>
<tr><th>Player</th><th>Goals</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['goals'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<footer><a href="index.php">⬅ Back</a></footer>
</div>
</body>
</html>
