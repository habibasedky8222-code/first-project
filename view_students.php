<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: log.php"); exit; }
include 'db.php';

$students = [];
if ($res = $conn->query("SELECT id, username, email, created_at FROM users WHERE role='student' ORDER BY id DESC")) {
    while ($r = $res->fetch_assoc()) $students[] = $r;
    $res->free();
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>students</title></head><body>
<h2>students menu</h2>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Bowrrows</th><th>Details</th></tr>
<?php foreach($students as $s): 
    $count = 0;
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM borrowed_books WHERE student_id = ?");
    $stmt->bind_param("i", $s['id']);
    $stmt->execute();
    $rr = $stmt->get_result()->fetch_assoc();
    $count = $rr['c'] ?? 0;
    $stmt->close();
?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= htmlspecialchars($s['username']) ?></td>
    <td><?= htmlspecialchars($s['email']) ?></td>
    <td><?= $count ?></td>
    <td><a href="student_dashboard.php?id=<?= $s['id'] ?>">view</a></td>
</tr>
<?php endforeach; ?>
</table>
<p><a href="admin_dashboard.php">return to admin dashboard.</a></p>
</body></html>