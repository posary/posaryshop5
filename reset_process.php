<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = mysqli_real_escape_string($conn, $_POST["code"]);
    $newpass = password_hash($_POST["password"], PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET password='$newpass' WHERE verify_code='$code'");

    header("Location: index.html");
    exit();
}
?>
