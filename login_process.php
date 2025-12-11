<?php
session_start();
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = $_POST["password"];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($password, $user["password"])) {
        if ($user["verified"] == 0) {
            die("الحساب غير مفعل - فعّل حسابك أولاً");
        }
        $_SESSION["user_id"] = $user["id"];
        header("Location: dashboard.html");
        exit();
    } else {
        die("بيانات غير صحيحة");
    }
}
?>
