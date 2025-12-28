<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. Admin only.");
}

require 'db.php';

$res = $conn->query("
    SELECT user, action, time
    FROM activity_log
    ORDER BY time DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Activity Log</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h2>🧾 Activity Log (Admin Only)</h2>

<table>
<tr>
    <th>User</th>
    <th>Action</th>
    <th>Time</th>
</tr>

<?php while ($r = $res->fetch_assoc()): ?>
<tr>
    <td><?= $r['user'] ?></td>
    <td><?= $r['action'] ?></td>
    <td><?= $r['time'] ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

</body>
</html>
