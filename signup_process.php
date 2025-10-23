<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hash

    $stmt = $conn->prepare("INSERT INTO staff (fullname, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $username, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Signup successful! You can now log in.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error: Username may already exist.'); window.history.back();</script>";
    }

    $stmt->close();
}
$conn->close();
?>
