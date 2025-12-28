<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';

/* Dashboard counts */
$players  = $conn->query("SELECT COUNT(*) c FROM player")->fetch_assoc()['c'];
$matches  = $conn->query("SELECT COUNT(*) c FROM match_table")->fetch_assoc()['c'];
$leagues  = $conn->query("SELECT COUNT(*) c FROM league")->fetch_assoc()['c'];

/* Recent matches */
$recent = $conn->query("
    SELECT date_of_match, time, winner 
    FROM match_table 
    ORDER BY date_of_match DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FBM Dashboard</title>
<link rel="stylesheet" href="style.css">
<script defer>
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("themeToggle");
    if (localStorage.theme === "dark") {
        document.body.classList.add("dark");
        toggle.checked = true;
    }
    toggle.addEventListener("change", () => {
        document.body.classList.toggle("dark");
        localStorage.theme = document.body.classList.contains("dark") ? "dark" : "light";
    });
});
</script>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>⚽ FBM</h2>

    <a href="index.php">🏠 Dashboard</a>
    <a href="leagues.php">🏆 Leagues</a>
    <a href="matches.php">⚽ Matches</a>
    <a href="search.php">🔍 Search Player</a>
    <a href="stats.php">📈 Statistics</a>
    <a href="teams.php">🏟 Teams</a>
    <a href="upcoming.php">🗓 Upcoming Matches</a>
    <a href="top_scorer.php">🧑‍💼 Top Scorers</a>
    <a href="active_team.php">⭐ Most Active Team</a>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="activity.php">🧾 Activity Log</a>
    <?php endif; ?>

    <a href="logout.php" class="logout">🚪 Logout</a>

    <div class="toggle">
        🌗 Dark Mode
        <input type="checkbox" id="themeToggle">
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user']) ?> 👋</h1>

    <!-- DASHBOARD CARDS -->
    <div class="cards">
        <div class="card">👤 Players<br><b><?= $players ?></b></div>
        <div class="card">⚽ Matches<br><b><?= $matches ?></b></div>
        <div class="card">🏆 Leagues<br><b><?= $leagues ?></b></div>
    </div>

    <!-- RECENT MATCHES -->
    <h2>⭐ Recent Matches</h2>
    <table>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Winner</th>
        </tr>
        <?php if ($recent->num_rows > 0): ?>
            <?php while ($r = $recent->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($r['date_of_match']) ?></td>
                <td><?= htmlspecialchars($r['time']) ?></td>
                <td><?= htmlspecialchars($r['winner']) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">No matches found</td></tr>
        <?php endif; ?>
    </table>

    <footer>
        DBMS Project | Football Management System
    </footer>
</div>

</body>
</html>
