<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: log.php"); exit; }
include 'db.php';

$admin_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'] ?? '';
    if ($password !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET email = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $email, $hash, $admin_id);
        $stmt->execute();
        $stmt->close();
        $msg = "Email and password are updated";
    } else {
        $stmt = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
        $stmt->bind_param("si", $email, $admin_id);
        $stmt->execute();
        $stmt->close();
        $msg = "Email is updated";
    }
    $stmt = $conn->prepare("SELECT id, username, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Edit</title></head><body>
<h2>update (<?= htmlspecialchars($admin['username']) ?>)</h2>
<form method="post">
    Email: <input name="email" value="<?= htmlspecialchars($admin['email']) ?>"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit">submit</button>
</form>
<?php if($msg) echo "<p style='color:green;'>$msg</p>"; ?>
<p><a href="admin_dashboard.php">return to admin dashboard.</a></p>
</body></html>