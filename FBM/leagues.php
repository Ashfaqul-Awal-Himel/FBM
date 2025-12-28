<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Leagues</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>🏆 Leagues</h2>

<table>
<tr><th>ID</th><th>Name</th><th>Division</th></tr>
<?php
$res=$conn->query("SELECT * FROM league");
if($res->num_rows==0) echo "<tr><td colspan='3'>No data</td></tr>";
while($r=$res->fetch_assoc()){
    echo "<tr><td>{$r['league_id']}</td><td>{$r['name']}</td><td>{$r['division']}</td></tr>";
}
?>
</table>

<footer><a href="index.php">⬅ Back</a></footer>
</div>

</body>
</html>
