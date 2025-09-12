<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: log.php");
    exit;
}
include 'db.php';

$books = [];
if ($res = $conn->query("SELECT * FROM books ORDER BY id DESC")) {
    while ($row = $res->fetch_assoc()) $books[] = $row;
    $res->free();
}

$borrowed = [];
$sql = "SELECT bb.id AS bid, b.title, u.username, bb.borrowed_date, bb.return_date
        FROM borrowed_books bb
        JOIN books b ON bb.book_id = b.id
        JOIN users u ON bb.student_id = u.id
        ORDER BY bb.borrowed_date DESC";
if ($res = $conn->query($sql)) {
    while ($row = $res->fetch_assoc()) $borrowed[] = $row;
    $res->free();
}

$student = null;
$search_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'])) {
    $sid = intval($_POST['student_id']);
    $stmt = $conn->prepare("SELECT id, username, email, created_at FROM users WHERE id = ? AND role='student'");
    if ($stmt) {
    $stmt->bind_param("ss", $title, $author);
    $stmt->execute();
    $stmt->close();
    header("location: admin_dashboard.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
    if (!$student) $search_msg = 'student not found.';
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Admin_Dashboard</title></head>
<body>
<h2>Admin Dashboard</h2>
<p>
    <a href="add.php">Add New Book</a> |
    <a href="view_students.php">view students</a> |
    <a href="update.php">update</a> |
    <a href="logout.php">logout</a>
</p>

<hr>
<h3>Search about student</h3>
<form method="post">
    <input name="student_id" placeholder="Enter ID" required>
    <button type="submit">Submit</button>
</form>
<?php if ($student): ?>
    <h4>Result</h4>
    <p>الـ ID: <?= $student['id'] ?> — Name: <?= htmlspecialchars($student['username']) ?> — Email: <?= htmlspecialchars($student['email']) ?></p>
<?php elseif ($search_msg): ?>
    <p><?= $search_msg ?></p>
<?php endif; ?>

<hr>
<h3>Menu of Books</h3>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Address</th><th>Author</th><th>status</th><th>missions</th></tr>
<?php foreach($books as $b): ?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= htmlspecialchars($b['title']) ?></td>
    <td><?= htmlspecialchars($b['author']) ?></td>
    <td><?= $b['status'] ?></td>
    <td>
        <a href="edit.php?id=<?= $b['id'] ?>">تعديل</a> |
        <a href="delete.php?id=<?= $b['id'] ?>" onclick="return confirm('Are you sure to delete that?')">delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<hr>
<h3>Bowrrowed Books</h3>
<?php if($borrowed): ?>
<table border="1" cellpadding="6">
<tr><th>#</th><th>Book</th><th>Student</th><th>Borrow Date</th><th>Return Date</th></tr>
<?php foreach($borrowed as $br): ?>
<tr>
    <td><?= $br['bid'] ?></td>
    <td><?= htmlspecialchars($br['title']) ?></td>
    <td><?= htmlspecialchars($br['username']) ?></td>
    <td><?= $br['borrowed_date'] ?></td>
    <td><?= $br['return_date'] ? $br['return_date'] : '-' ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p>Not found any borrows books</p>
<?php endif; ?>

</body>
</html>