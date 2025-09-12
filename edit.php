<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: log.php"); exit; }
include 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { die("unknown book"); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $status = ($_POST['status'] === 'borrowed') ? 'borrowed' : 'available';
    $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssi", $title, $author, $status, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_dashboard.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$book = $res->fetch_assoc();
$stmt->close();
if (!$book) die("book not found.");
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>edit book</title></head><body>
<h2>edit book</h2>
<form method="post">
    Address: <input name="title" value="<?= htmlspecialchars($book['title']) ?>" required><br><br>
    Author: <input name="author" value="<?= htmlspecialchars($book['author']) ?>"><br><br>
    status:
    <select name="status">
        <option value="available" <?= $book['status']=='available' ? 'selected' : '' ?>>Available</option>
        <option value="borrowed" <?= $book['status']=='borrowed' ? 'selected' : '' ?>>is bowrrowed</option>
    </select><br><br>
    <button type="submit">submit</button>
</form>
<p><a href="admin_dashboard.php">return to admin dashboard.</a></p>
</body></html>