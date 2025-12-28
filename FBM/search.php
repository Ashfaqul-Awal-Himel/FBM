<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
require 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Search Player</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>🔍 Search Player</h2>

<form method="GET">
<input type="text" name="q" placeholder="Player name">
<select name="pos">
<option value="">Any Position</option>
<option>Forward</option>
<option>Midfielder</option>
<option>Defender</option>
<option>Goalkeeper</option>
</select>
<button>Search</button>
</form>

<?php
if(isset($_GET['q'])){
    $q=$_GET['q']; $pos=$_GET['pos'];
    $sql="SELECT * FROM player WHERE name LIKE '%$q%'";
    if($pos!="") $sql.=" AND position='$pos'";
    $res=$conn->query($sql);

    if($res->num_rows>0){
        echo "<table><tr><th>Name</th><th>Position</th></tr>";
        while($r=$res->fetch_assoc()){
            echo "<tr><td>{$r['name']}</td><td>{$r['position']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='message'>No players found</p>";
    }
}
?>

<footer><a href="index.php">⬅ Back</a></footer>
</div>

</body>
</html>
