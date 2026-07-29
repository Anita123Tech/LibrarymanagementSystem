<?php
session_start();

include("db.php");
$db = new db();
$db->setconnection();
$conn = $db->connection;

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$username]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['admin'] = $row['username'];
        echo "<script>alert('Login Successful'); window.location.href='admin_service_dashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid Email or Password'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid Email or Password'); window.history.back();</script>";
}
?>
