<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Matches</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>⚽ Matches</h2>

<table>
<tr><th>Date</th><th>Time</th><th>Winner</th></tr>
<?php
$res=$conn->query("SELECT * FROM match_table ORDER BY date_of_match DESC");
while($r=$res->fetch_assoc()){
    echo "<tr><td>{$r['date_of_match']}</td><td>{$r['time']}</td><td>{$r['winner']}</td></tr>";
}
?>
</table>

<footer><a href="index.php">⬅ Back</a></footer>
</div>

</body>
</html>
