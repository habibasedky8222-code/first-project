<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: log.php"); exit; }
include 'db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    if ($title === '') $err = "write title please";
    else {
        $stmt = $conn->prepare("INSERT INTO books (title, author, status, created_at) VALUES (?, ?, 'available', NOW())");
       
if ($stmt) {
    $stmt->bind_param("ss", $title, $author);
    $stmt->execute();
    $stmt->close();
    header("location: admin_dashboard.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
        header("Location: admin_dashboard.php");
        exit;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>add book</title></head><body>
<h2>Add new book</h2>
<form method="post">
    title: <input name="title" required><br><br>
    Author: <input name="author"><br><br>
    <button type="submit">submit</button>
</form>
<?php if($err) echo "<p style='color:red;'>$err</p>"; ?>
<p><a href="admin_dashboard.php">Return to admin dashboard</a></p>
</body></html>